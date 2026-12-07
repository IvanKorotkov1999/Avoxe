<?php

namespace app\modules\catalog\models;

use yii\db\ActiveRecord;
use app\modules\media\models\Media;

class ProductFinish extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'ProductFinish';
    }

    public function getImage(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Media::class, ['Id' => 'ImageId']);
    }
}
