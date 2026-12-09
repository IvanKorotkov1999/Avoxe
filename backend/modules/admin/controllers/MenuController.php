<?php

namespace app\modules\admin\controllers;

use app\modules\admin\components\CrudController;
use app\modules\page\models\MenuItem;
use yii\db\ActiveRecord;

/**
 * Links of the header and footer menus.
 */
class MenuController extends CrudController
{
    protected int $pageSize = 200;

    protected function modelClass(): string
    {
        return MenuItem::class;
    }

    protected function title(): string
    {
        return 'Меню сайта';
    }

    protected function orderBy(): array
    {
        // Header first; children right after their parent.
        return [
            'Menu' => SORT_ASC,
            new \yii\db\Expression('COALESCE((SELECT p.SortOrder FROM MenuItem p WHERE p.Id = MenuItem.ParentId), MenuItem.SortOrder)'),
            new \yii\db\Expression('COALESCE(MenuItem.ParentId, MenuItem.Id)'),
            new \yii\db\Expression('MenuItem.ParentId IS NOT NULL'),
            'SortOrder' => SORT_ASC,
        ];
    }

    protected function fields(ActiveRecord $model): array
    {
        $parents = ['' => '— верхний уровень —'];
        $query = MenuItem::find()->where(['Menu' => 'Header', 'ParentId' => null])
            ->andFilterWhere(['<>', 'Id', $model->Id])->orderBy('SortOrder');
        foreach ($query->all() as $item) {
            $parents[$item->Id] = $item->Title;
        }

        return [
            'Title' => ['label' => 'Название пункта', 'required' => true, 'max' => 190],
            'Url' => ['label' => 'Ссылка', 'required' => true, 'max' => 255, 'placeholder' => '/services',
                'hint' => 'Адрес страницы сайта (начинается с /) или полная ссылка https://…'],
            'Menu' => ['label' => 'Меню', 'type' => 'select', 'options' => ['Header' => 'Шапка', 'Footer' => 'Подвал'], 'default' => 'Header'],
            'ParentId' => ['label' => 'Вложен в пункт шапки', 'type' => 'select', 'options' => $parents,
                'hint' => 'Вложенные пункты открываются выпадающим списком. В подвале вложенности нет.'],
            'SortOrder' => ['label' => 'Порядок', 'type' => 'number', 'default' => 100, 'hint' => 'Меньше число — раньше в меню.'],
            'IsVisible' => ['label' => 'Показывать на сайте', 'type' => 'bool', 'default' => 1],
        ];
    }

    protected function columns(): array
    {
        return ['Title' => 'Пункт', 'Url' => 'Ссылка', 'Menu' => 'Меню', 'ParentId' => 'Вложен в', 'SortOrder' => 'Порядок', 'IsVisible' => 'Показан'];
    }

    protected function beforeSave(ActiveRecord $model, array $data, bool $isNew): array
    {
        if (!preg_match('~^(/|#|https?://|tel:|mailto:)~', (string) $model->Url)) {
            return ['Url' => 'Ссылка должна начинаться с / или https://'];
        }
        $model->ParentId = $model->ParentId === '' || $model->Menu === 'Footer' ? null : (int) $model->ParentId;
        if ($model->ParentId !== null && !$isNew && MenuItem::find()->where(['ParentId' => $model->Id])->exists()) {
            return ['ParentId' => 'У этого пункта есть вложенные — сам он вложенным быть не может.'];
        }

        return [];
    }
}
