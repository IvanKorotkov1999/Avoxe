<?php

namespace app\modules\catalog\models;

use yii\db\ActiveRecord;
use app\modules\media\models\Media;

class ProductMedia extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'ProductMedia';
    }

    public function getMedia(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Media::class, ['Id' => 'MediaId']);
    }
}
