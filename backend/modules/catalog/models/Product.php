<?php

namespace app\modules\catalog\models;

use yii\db\ActiveRecord;
use app\modules\media\models\Media;

class Product extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'Product';
    }

    public function getCategory(): \yii\db\ActiveQuery
    {
        return $this->hasOne(ProductCategory::class, ['Id' => 'CategoryId']);
    }
    public function getCover(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Media::class, ['Id' => 'CoverId']);
    }
    public function getSpecs(): \yii\db\ActiveQuery
    {
        return $this->hasMany(ProductSpec::class, ['ProductId' => 'Id']);
    }
    public function getFinishes(): \yii\db\ActiveQuery
    {
        return $this->hasMany(ProductFinish::class, ['ProductId' => 'Id']);
    }
    public function getGallery(): \yii\db\ActiveQuery
    {
        return $this->hasMany(ProductMedia::class, ['ProductId' => 'Id']);
    }
}
