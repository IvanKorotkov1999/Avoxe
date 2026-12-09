<?php

namespace app\modules\admin\controllers;

use app\modules\admin\components\CrudController;
use app\modules\page\models\Review;
use yii\db\ActiveRecord;

class ReviewController extends CrudController
{
    protected function modelClass(): string
    {
        return Review::class;
    }

    protected function title(): string
    {
        return 'Отзывы';
    }

    protected function fields(ActiveRecord $model): array
    {
        return [
            'Title' => ['label' => 'Заголовок', 'required' => true, 'max' => 190, 'wide' => true],
            'Author' => ['label' => 'Автор', 'max' => 190],
            'ReviewDate' => ['label' => 'Дата', 'type' => 'date'],
            'Text' => ['label' => 'Текст', 'type' => 'textarea', 'rows' => 6, 'wide' => true],
            'ScanId' => ['label' => 'Скан / фото письма', 'type' => 'image'],
            'SortOrder' => ['label' => 'Порядок', 'type' => 'number', 'default' => 100],
            'IsVisible' => ['label' => 'Показывать на сайте', 'type' => 'bool', 'default' => 1],
        ];
    }

    protected function columns(): array
    {
        return ['ScanId' => '', 'Title' => 'Заголовок', 'Author' => 'Автор', 'SortOrder' => 'Порядок', 'IsVisible' => 'Показан'];
    }
}
