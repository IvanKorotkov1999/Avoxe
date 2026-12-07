<?php

namespace app\modules\page\models;

use yii\db\ActiveRecord;
use app\modules\media\models\Media;

class Partner extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'Partner';
    }

    public function getLogo(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Media::class, ['Id' => 'LogoId']);
    }
}
