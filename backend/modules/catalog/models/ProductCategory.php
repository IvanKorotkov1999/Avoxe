<?php

namespace app\modules\catalog\models;

use yii\db\ActiveRecord;

class ProductCategory extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'ProductCategory';
    }

    public function getProducts(): \yii\db\ActiveQuery
    {
        return $this->hasMany(Product::class, ['CategoryId' => 'Id']);
    }
}
