<?php

namespace app\modules\page\models;

use yii\db\ActiveRecord;
use app\modules\media\models\Media;

class Review extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'Review';
    }

    public function getScan(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Media::class, ['Id' => 'ScanId']);
    }
}
