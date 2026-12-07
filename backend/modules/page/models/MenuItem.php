<?php

namespace app\modules\page\models;

use yii\db\ActiveRecord;

class MenuItem extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'MenuItem';
    }

    public function getChildren(): \yii\db\ActiveQuery
    {
        return $this->hasMany(MenuItem::class, ['ParentId' => 'Id']);
    }
}
