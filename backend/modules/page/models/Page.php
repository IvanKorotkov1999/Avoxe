<?php

namespace app\modules\page\models;

use yii\db\ActiveRecord;
use app\modules\media\models\Media;

class Page extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'Page';
    }

    public function getBlocks(): \yii\db\ActiveQuery
    {
        return $this->hasMany(PageBlock::class, ['PageId' => 'Id']);
    }
    public function getOgImage(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Media::class, ['Id' => 'OgImageId']);
    }
}
