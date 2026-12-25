<?php

namespace app\modules\admin\controllers;

use app\modules\admin\components\CrudController;
use app\modules\page\models\Faq;
use yii\db\ActiveRecord;

/**
 * The shared list of questions: shown on the pages whose own questions are not saved yet.
 */
class CommonFaqController extends CrudController
{
    protected function modelClass(): string
    {
        return Faq::class;
    }

    protected function title(): string
    {
        return 'Общий список вопросов';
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
            'IsOnHome' => ['label' => 'Входит в короткий список', 'type' => 'bool', 'default' => 1, 'hint' => 'Общий список показывается на страницах, у которых ещё нет своих вопросов. Свои вопросы страницы задаются в «Страницы» → блок «Вопросы и ответы». Короткий список — для всех страниц, полный — для страницы «Вопросы и ответы».'],
            'IsVisible' => ['label' => 'Показывать на сайте', 'type' => 'bool', 'default' => 1],
        ];
    }

    protected function columns(): array
    {
        return ['Question' => 'Вопрос', 'SortOrder' => 'Порядок', 'IsOnHome' => 'В коротком списке', 'IsVisible' => 'Показан'];
    }
}
