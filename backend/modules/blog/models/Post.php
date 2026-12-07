<?php

namespace app\modules\blog\models;

use yii\db\ActiveRecord;
use app\modules\media\models\Media;

class Post extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'Post';
    }

    public function getCover(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Media::class, ['Id' => 'CoverId']);
    }
}
