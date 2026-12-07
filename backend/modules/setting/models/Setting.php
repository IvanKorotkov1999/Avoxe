<?php

namespace app\modules\setting\models;

use yii\db\ActiveRecord;

class Setting extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'Setting';
    }
}
