<?php

namespace app\modules\user\models;

use Yii;
use yii\db\ActiveRecord;
use yii\web\IdentityInterface;

/**
 * A CMS user. Admin manages everything; Editor works with content and leads only.
 */
class User extends ActiveRecord implements IdentityInterface
{
    public const ROLES = ['Admin' => 'Администратор', 'Editor' => 'Редактор'];
    public const MIN_PASSWORD_LENGTH = 10;

    public static function tableName(): string
    {
        return 'User';
    }

    public static function findIdentity($id): ?self
    {
        return static::findOne(['Id' => $id, 'IsActive' => 1]);
    }

    public static function findIdentityByAccessToken($token, $type = null): ?self
    {
        return null;
    }

    public function getId(): int
    {
        return (int) $this->Id;
    }

    public function getAuthKey(): string
    {
        return (string) $this->AuthKey;
    }

    public function validateAuthKey($authKey): bool
    {
        return hash_equals($this->getAuthKey(), (string) $authKey);
    }

    public function isAdmin(): bool
    {
        return $this->Role === 'Admin';
    }

    public function validatePassword(string $password): bool
    {
        return Yii::$app->security->validatePassword($password, (string) $this->PasswordHash);
    }

    /** Changing the password also signs the user out everywhere else. */
    public function setPassword(string $password): void
    {
        $this->PasswordHash = Yii::$app->security->generatePasswordHash($password);
        $this->AuthKey = Yii::$app->security->generateRandomString(48);
    }
}
