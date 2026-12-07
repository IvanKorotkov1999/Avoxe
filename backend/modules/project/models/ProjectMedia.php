<?php

namespace app\modules\project\models;

use yii\db\ActiveRecord;
use app\modules\media\models\Media;

class ProjectMedia extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'ProjectMedia';
    }

    public function getMedia(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Media::class, ['Id' => 'MediaId']);
    }
}
