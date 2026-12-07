<?php

namespace app\modules\user\models;

use yii\db\ActiveRecord;

class LoginAttempt extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'LoginAttempt';
    }
}
