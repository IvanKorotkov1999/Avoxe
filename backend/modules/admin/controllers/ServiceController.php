<?php

namespace app\modules\admin\controllers;

use app\modules\admin\components\CrudController;
use app\modules\service\models\Service;
use yii\db\ActiveRecord;

/**
 * Service cards. Each service has its own page (texts and SEO are edited in "Страницы"),
 * so services are not created or deleted here.
 */
class ServiceController extends CrudController
{
    protected bool $canCreate = false;
    protected bool $canDelete = false;

    protected function modelClass(): string
    {
        return Service::class;
    }

    protected function title(): string
    {
        return 'Услуги';
    }

    protected function fields(ActiveRecord $model): array
    {
        return [
            'Name' => ['label' => 'Название', 'required' => true, 'max' => 190, 'wide' => true,
                'hint' => 'Показывается в карточках, меню формы заявки и на главной.'],
            'ShortDescription' => ['label' => 'Описание на главной', 'type' => 'textarea', 'rows' => 3, 'max' => 500, 'wide' => true],
            'CardText' => ['label' => 'Описание в карточке раздела «Услуги»', 'type' => 'textarea', 'rows' => 3, 'max' => 500, 'wide' => true],
            'ImageId' => ['label' => 'Фото на главной', 'type' => 'image'],
            'CoverId' => ['label' => 'Фото в разделе «Услуги»', 'type' => 'image'],
            'SortOrder' => ['label' => 'Порядок', 'type' => 'number'],
            'IsVisible' => ['label' => 'Показывать на сайте', 'type' => 'bool'],
        ];
    }

    protected function columns(): array
    {
        return ['CoverId' => '', 'Name' => 'Название', 'SortOrder' => 'Порядок', 'IsVisible' => 'Показана'];
    }

    protected function extraView(): ?string
    {
        return '@app/modules/admin/views/crud/_service-page';
    }

    protected function publicUrl(ActiveRecord $model): ?string
    {
        return $model->page ? '/' . $model->page->Slug : null;
    }
}
