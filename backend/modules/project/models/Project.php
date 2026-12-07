<?php

namespace app\modules\project\models;

use yii\db\ActiveRecord;
use app\modules\media\models\Media;

class Project extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'Project';
    }

    public function getCover(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Media::class, ['Id' => 'CoverId']);
    }
    public function getGallery(): \yii\db\ActiveQuery
    {
        return $this->hasMany(ProjectMedia::class, ['ProjectId' => 'Id']);
    }
}
