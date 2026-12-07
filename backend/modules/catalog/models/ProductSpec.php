<?php

namespace app\modules\catalog\models;

use yii\db\ActiveRecord;

class ProductSpec extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'ProductSpec';
    }
}
