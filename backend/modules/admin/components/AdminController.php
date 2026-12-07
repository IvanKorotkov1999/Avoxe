<?php

namespace app\modules\admin\components;

use app\modules\user\models\User;
use Yii;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;

/**
 * Base controller of the CMS: requires a signed-in user and keeps pages out of caches and search engines.
 */
abstract class AdminController extends Controller
{
    public $layout = '@app/modules/admin/views/layouts/main';

    /** Sections available to the Admin role only. */
    protected bool $adminOnly = false;

    public function beforeAction($action): bool
    {
        $headers = Yii::$app->response->headers;
        $headers->set('X-Robots-Tag', 'noindex, nofollow');
        $headers->set('Cache-Control', 'no-store');
        $headers->set('X-Frame-Options', 'DENY');

        if (!parent::beforeAction($action)) {
            return false;
        }
        if (Yii::$app->user->isGuest) {
            Yii::$app->user->loginRequired();
            return false;
        }
        if ($this->adminOnly && !$this->currentUser()->isAdmin()) {
            throw new ForbiddenHttpException('Раздел доступен только администратору.');
        }

        return true;
    }

    protected function currentUser(): User
    {
        return Yii::$app->user->identity;
    }

    protected function flash(string $message, string $type = 'success'): void
    {
        Yii::$app->session->addFlash($type, $message);
    }

    /** State-changing actions accept POST only (CSRF is validated by Yii). */
    protected function requirePost(): void
    {
        if (!Yii::$app->request->isPost) {
            throw new \yii\web\MethodNotAllowedHttpException('Метод не поддерживается.');
        }
    }
}
