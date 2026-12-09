<?php

namespace app\modules\admin\controllers;

use app\modules\admin\components\CrudController;
use app\modules\user\models\User;
use Yii;
use yii\db\ActiveRecord;
use yii\web\Response;

class UserController extends CrudController
{
    protected bool $adminOnly = true;

    public function beforeAction($action): bool
    {
        // Everyone may change their own password.
        if ($action->id === 'password') {
            $this->adminOnly = false;
        }
        return parent::beforeAction($action);
    }

    protected function modelClass(): string
    {
        return User::class;
    }

    protected function title(): string
    {
        return 'Пользователи';
    }

    protected function orderBy(): array
    {
        return ['Id' => SORT_ASC];
    }

    protected function recordName(ActiveRecord $model): string
    {
        return $model->Name ?: $model->Login;
    }

    protected function fields(ActiveRecord $model): array
    {
        return [
            'Login' => ['label' => 'Логин', 'required' => true, 'max' => 64],
            'Email' => ['label' => 'E-mail', 'required' => true, 'max' => 190],
            'Name' => ['label' => 'Имя', 'max' => 190],
            'Role' => ['label' => 'Роль', 'type' => 'select', 'options' => User::ROLES, 'default' => 'Editor',
                'hint' => 'Редактор работает с заявками и содержимым; настройки и пользователи доступны администратору.'],
            'Password' => ['label' => $model->isNewRecord ? 'Пароль' : 'Новый пароль', 'type' => 'password',
                'required' => $model->isNewRecord,
                'hint' => 'Не короче ' . User::MIN_PASSWORD_LENGTH . ' символов.' . ($model->isNewRecord ? '' : ' Оставьте пустым, чтобы не менять.')],
            'IsActive' => ['label' => 'Доступ разрешён', 'type' => 'bool', 'default' => 1],
        ];
    }

    protected function columns(): array
    {
        return ['Login' => 'Логин', 'Name' => 'Имя', 'Email' => 'E-mail', 'Role' => 'Роль', 'LastLoginAt' => 'Последний вход', 'IsActive' => 'Доступ'];
    }

    protected function beforeSave(ActiveRecord $model, array $data, bool $isNew): array
    {
        $errors = [];
        if (!preg_match('/^[a-zA-Z0-9_.\-]{3,64}$/', (string) $model->Login)) {
            $errors['Login'] = 'Логин: 3–64 латинских буквы, цифры, точка, дефис.';
        } elseif (User::find()->where(['Login' => $model->Login])->andFilterWhere(['<>', 'Id', $model->Id])->exists()) {
            $errors['Login'] = 'Такой логин уже есть.';
        }
        if (!filter_var($model->Email, FILTER_VALIDATE_EMAIL)) {
            $errors['Email'] = 'Проверьте адрес электронной почты.';
        } elseif (User::find()->where(['Email' => $model->Email])->andFilterWhere(['<>', 'Id', $model->Id])->exists()) {
            $errors['Email'] = 'Пользователь с таким адресом уже есть.';
        }

        $password = (string) ($data['Password'] ?? '');
        if ($password !== '' || $isNew) {
            if (mb_strlen($password) < User::MIN_PASSWORD_LENGTH) {
                $errors['Password'] = 'Пароль — не короче ' . User::MIN_PASSWORD_LENGTH . ' символов.';
            } else {
                $model->setPassword($password);
            }
        }

        // Never leave the site without an administrator who can sign in.
        $losesAdmin = !$isNew && ($model->Role !== 'Admin' || !$model->IsActive);
        if ($losesAdmin && !$this->hasOtherAdmin($model)) {
            $errors['Role'] = 'Это единственный администратор: нельзя снять роль или закрыть доступ.';
        }

        return $errors;
    }

    protected function afterSave(ActiveRecord $model, bool $isNew): void
    {
        // The password change replaced the auth key; keep the current user signed in.
        if ($model->Id === $this->currentUser()->Id) {
            Yii::$app->user->login($model);
        }
    }

    protected function deleteGuard(ActiveRecord $model): ?string
    {
        if ($model->Id === $this->currentUser()->Id) {
            return 'Нельзя удалить собственную учётную запись.';
        }
        return $this->hasOtherAdmin($model) ? null : 'Нельзя удалить единственного администратора.';
    }

    /** Change of the own password. */
    public function actionPassword(): string|Response
    {
        $user = $this->currentUser();
        $error = null;

        if (Yii::$app->request->isPost) {
            $current = (string) Yii::$app->request->post('current', '');
            $new = (string) Yii::$app->request->post('new', '');
            if (!$user->validatePassword($current)) {
                $error = 'Текущий пароль указан неверно.';
            } elseif (mb_strlen($new) < User::MIN_PASSWORD_LENGTH) {
                $error = 'Новый пароль — не короче ' . User::MIN_PASSWORD_LENGTH . ' символов.';
            } else {
                $user->setPassword($new);
                $user->UpdatedAt = date('Y-m-d H:i:s');
                $user->save(false);
                Yii::$app->user->login($user);
                $this->flash('Пароль изменён.');

                return $this->redirect(['password']);
            }
        }

        return $this->render('@app/modules/admin/views/auth/password', ['error' => $error]);
    }

    private function hasOtherAdmin(ActiveRecord $model): bool
    {
        return User::find()->where(['Role' => 'Admin', 'IsActive' => 1])->andWhere(['<>', 'Id', $model->Id])->exists();
    }
}
