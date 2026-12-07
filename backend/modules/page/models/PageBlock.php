<?php

namespace app\modules\page\models;

use yii\db\ActiveRecord;
use app\modules\media\models\Media;

class PageBlock extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'PageBlock';
    }

    public function getPage(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Page::class, ['Id' => 'PageId']);
    }
    public function getMedia(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Media::class, ['Id' => 'MediaId']);
    }
}
