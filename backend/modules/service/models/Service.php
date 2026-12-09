<?php

namespace app\modules\service\models;

use yii\db\ActiveRecord;
use app\modules\media\models\Media;

use app\modules\page\models\Page;

class Service extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'Service';
    }

    public function getPage(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Page::class, ['Id' => 'PageId']);
    }
    public function getCover(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Media::class, ['Id' => 'CoverId']);
    }
    public function getImage(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Media::class, ['Id' => 'ImageId']);
    }
}
