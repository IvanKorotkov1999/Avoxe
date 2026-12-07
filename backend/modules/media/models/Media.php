<?php

namespace app\modules\media\models;

use yii\db\ActiveRecord;

class Media extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'Media';
    }

    /** Public URL of the original file. */
    public function getUrl(): string
    {
        return $this->Path;
    }
}
