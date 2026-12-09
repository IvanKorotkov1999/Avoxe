<?php

namespace app\modules\admin\controllers;

use app\modules\user\models\LoginAttempt;
use app\modules\user\models\User;
use Yii;
use yii\web\Controller;
use yii\web\Response;

/**
 * Sign-in, sign-out and creation of the very first administrator.
 */
class AuthController extends Controller
{
    public $layout = '@app/modules/admin/views/layouts/guest';

    /** Failed attempts allowed from one address (or for one login) within the window. */
    private const MAX_FAILURES = 5;
    private const WINDOW_MINUTES = 15;
    /** How long "remember me" keeps the session. */
    private const REMEMBER_SECONDS = 14 * 24 * 3600;

    public function beforeAction($action): bool
    {
        $headers = Yii::$app->response->headers;
        $headers->set('X-Robots-Tag', 'noindex, nofollow');
        $headers->set('Cache-Control', 'no-store');
        $headers->set('X-Frame-Options', 'DENY');

        return parent::beforeAction($action);
    }

    public function actionLogin(): string|Response
    {
        if (!Yii::$app->user->isGuest) {
            return $this->redirect(['/admin/dashboard/index']);
        }
        if (!User::find()->exists()) {
            return $this->redirect(['setup']);
        }

        $request = Yii::$app->request;
        $login = trim((string) $request->post('login', ''));
        $error = null;

        if ($request->isPost) {
            $ip = (string) $request->userIP;
            if ($this->isLocked($login, $ip)) {
                $error = 'Слишком много неудачных попыток. Повторите через ' . self::WINDOW_MINUTES . ' минут.';
            } else {
                $user = User::find()
                    ->where(['IsActive' => 1])
                    ->andWhere(['or', ['Login' => $login], ['Email' => $login]])
                    ->one();
                $valid = $user !== null && $user->validatePassword((string) $request->post('password', ''));
                $this->logAttempt($login, $ip, $valid);

                if ($valid) {
                    $user->updateAttributes(['LastLoginAt' => date('Y-m-d H:i:s')]);
                    Yii::$app->user->login($user, $request->post('remember') ? self::REMEMBER_SECONDS : 0);

                    return $this->redirect(Yii::$app->user->getReturnUrl(['/admin/dashboard/index']));
                }
                $error = 'Неверный логин или пароль.';
            }
        }

        return $this->render('login', ['login' => $login, 'error' => $error]);
    }

    public function actionLogout(): Response
    {
        if (Yii::$app->request->isPost) {
            Yii::$app->user->logout();
        }

        return $this->redirect(['login']);
    }

    /**
     * Creates the first administrator. Works only while there are no users at all and
     * requires the deploy token, so a stranger cannot claim a freshly installed site.
     */
    public function actionSetup(): string|Response
    {
        if (User::find()->exists()) {
            return $this->redirect(['login']);
        }

        $request = Yii::$app->request;
        $expected = (string) (Yii::$app->params['deployToken'] ?? '');
        $tokenRequired = $expected !== '' || !YII_DEBUG;
        $values = ['login' => '', 'email' => '', 'name' => ''];
        $errors = [];

        if ($request->isPost) {
            foreach ($values as $key => $_) {
                $values[$key] = trim((string) $request->post($key, ''));
            }
            $password = (string) $request->post('password', '');
            $ip = (string) $request->userIP;

            if ($this->isLocked('setup', $ip)) {
                $errors['token'] = 'Слишком много попыток. Повторите через ' . self::WINDOW_MINUTES . ' минут.';
            } elseif ($tokenRequired && ($expected === '' || !hash_equals($expected, (string) $request->post('token', '')))) {
                $this->logAttempt('setup', $ip, false);
                $errors['token'] = 'Неверный ключ установки.';
            }
            if (!preg_match('/^[a-zA-Z0-9_.\-]{3,64}$/', $values['login'])) {
                $errors['login'] = 'Логин: 3–64 латинских буквы, цифры, точка, дефис.';
            }
            if (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
                $errors['email'] = 'Проверьте адрес электронной почты.';
            }
            if (mb_strlen($password) < User::MIN_PASSWORD_LENGTH) {
                $errors['password'] = 'Пароль — не короче ' . User::MIN_PASSWORD_LENGTH . ' символов.';
            }

            if (!$errors) {
                $now = date('Y-m-d H:i:s');
                $user = new User([
                    'Login' => $values['login'],
                    'Email' => $values['email'],
                    'Name' => $values['name'],
                    'Role' => 'Admin',
                    'IsActive' => 1,
                    'CreatedAt' => $now,
                    'UpdatedAt' => $now,
                ]);
                $user->setPassword($password);
                $user->save(false);
                Yii::$app->user->login($user);

                return $this->redirect(['/admin/dashboard/index']);
            }
        }

        return $this->render('setup', ['values' => $values, 'errors' => $errors, 'tokenRequired' => $tokenRequired]);
    }

    private function isLocked(string $login, string $ip): bool
    {
        $since = date('Y-m-d H:i:s', time() - self::WINDOW_MINUTES * 60);
        $failed = LoginAttempt::find()->where(['IsSuccess' => 0])->andWhere(['>=', 'CreatedAt', $since]);

        return (clone $failed)->andWhere(['Ip' => $ip])->count() >= self::MAX_FAILURES
            || ($login !== '' && (clone $failed)->andWhere(['Login' => mb_substr($login, 0, 64)])->count() >= self::MAX_FAILURES);
    }

    private function logAttempt(string $login, string $ip, bool $success): void
    {
        (new LoginAttempt([
            'Login' => mb_substr($login, 0, 64),
            'Ip' => mb_substr($ip, 0, 45),
            'IsSuccess' => $success ? 1 : 0,
            'CreatedAt' => date('Y-m-d H:i:s'),
        ]))->save(false);
    }
}
