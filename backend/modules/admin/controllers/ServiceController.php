<?php

namespace app\modules\admin\controllers;

use app\modules\admin\components\CrudController;
use app\modules\admin\components\PageManager;
use app\modules\service\models\Service;
use yii\db\ActiveRecord;

/**
 * Services. Each service has its own page: creating a service creates the page and a link
 * in the "Услуги" menu, deleting it removes them. Texts and SEO of the page are edited in "Страницы".
 */
class ServiceController extends CrudController
{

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
        $slug = $model->isNewRecord ? [
            'Slug' => ['label' => 'Адрес страницы', 'virtual' => true, 'max' => 150, 'placeholder' => 'proektirovanie-osvescheniya',
                'hint' => 'Латиница, цифры и дефис: /services/адрес. Пустое поле — составим из названия.'],
        ] : [];

        return [
            'Name' => ['label' => 'Название', 'required' => true, 'max' => 190, 'wide' => true,
                'hint' => 'Показывается в карточках, меню формы заявки и на главной.'],
        ] + $slug + [
            'ShortDescription' => ['label' => 'Описание на главной', 'type' => 'textarea', 'rows' => 3, 'max' => 500, 'wide' => true],
            'CardText' => ['label' => 'Описание в карточке раздела «Услуги»', 'type' => 'textarea', 'rows' => 3, 'max' => 500, 'wide' => true],
            'ImageId' => ['label' => 'Фото на главной', 'type' => 'image'],
            'CoverId' => ['label' => 'Фото в разделе «Услуги» и на странице услуги', 'type' => 'image'],
            'SortOrder' => ['label' => 'Порядок', 'type' => 'number', 'default' => 100, 'hint' => 'Меньше число — выше в списке.'],
            'IsVisible' => ['label' => 'Показывать на сайте', 'type' => 'bool', 'default' => 1],
        ];
    }

    protected function columns(): array
    {
        return ['CoverId' => '', 'Name' => 'Название', 'SortOrder' => 'Порядок', 'IsVisible' => 'Показана'];
    }

    private string $newSlug = '';

    protected function beforeSave(ActiveRecord $model, array $data, bool $isNew): array
    {
        if (!$isNew) {
            return [];
        }
        $slug = strtolower(trim((string) ($data['Slug'] ?? ''), " /\t"));
        if ($slug === '') {
            $slug = PageManager::slugFromName((string) $model->Name);
        }
        if (str_contains($slug, '/')) {
            return ['Slug' => 'Адрес услуги — одно слово без косой черты.'];
        }
        if (($error = PageManager::slugError('services/' . $slug)) !== null) {
            return ['Slug' => $error];
        }
        $this->newSlug = 'services/' . $slug;

        return [];
    }

    protected function beforeInsert(ActiveRecord $model, array $data): void
    {
        $page = PageManager::create((string) $model->Name, $this->newSlug, 'service');
        PageManager::addToMenu($page, (string) $model->Name, '/services');
        $model->PageId = $page->Id;
    }

    /** The page goes together with the service, as do the menu links to it. */
    protected function performDelete(ActiveRecord $model): void
    {
        $page = $model->page;
        if ($page !== null) {
            PageManager::delete($page);
        } else {
            $model->delete();
        }
    }

    protected function deleteGuard(ActiveRecord $model): ?string
    {
        return Service::find()->count() > 1 ? null : 'Нельзя удалить последнюю услугу.';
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
