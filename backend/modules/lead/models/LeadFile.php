<?php

namespace app\modules\lead\models;

use yii\db\ActiveRecord;

class LeadFile extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'LeadFile';
    }
}
