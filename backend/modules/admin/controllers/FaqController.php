<?php

namespace app\modules\admin\controllers;

use app\modules\admin\components\CrudController;
use app\modules\page\models\Faq;
use yii\db\ActiveRecord;

class FaqController extends CrudController
{
    protected function modelClass(): string
    {
        return Faq::class;
    }

    protected function title(): string
    {
        return 'Вопросы и ответы';
    }

    protected function recordName(ActiveRecord $model): string
    {
        return (string) $model->Question;
    }

    protected function fields(ActiveRecord $model): array
    {
        return [
            'Question' => ['label' => 'Вопрос', 'required' => true, 'max' => 500, 'wide' => true],
            'Answer' => ['label' => 'Ответ', 'type' => 'textarea', 'rows' => 7, 'required' => true, 'wide' => true],
            'SortOrder' => ['label' => 'Порядок', 'type' => 'number', 'hint' => 'Меньше число — выше в списке.', 'default' => 100],
            'IsOnHome' => ['label' => 'Показывать на главной и страницах услуг', 'type' => 'bool', 'default' => 1],
            'IsVisible' => ['label' => 'Показывать на сайте', 'type' => 'bool', 'default' => 1],
        ];
    }

    protected function columns(): array
    {
        return ['Question' => 'Вопрос', 'SortOrder' => 'Порядок', 'IsOnHome' => 'На главной', 'IsVisible' => 'Показан'];
    }
}
