<?php

namespace app\modules\blog\models;

use app\modules\media\models\Media;
use yii\db\ActiveRecord;

class PostMedia extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'PostMedia';
    }

    public function getMedia(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Media::class, ['Id' => 'MediaId']);
    }
}
