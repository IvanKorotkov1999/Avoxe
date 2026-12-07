<?php

namespace app\modules\page\models;

use yii\db\ActiveRecord;

class Faq extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'Faq';
    }
}
