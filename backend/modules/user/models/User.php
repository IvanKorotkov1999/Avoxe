<?php

namespace app\modules\user\models;

use yii\db\ActiveRecord;

class User extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'User';
    }
}
