<?php

namespace app\modules\admin\controllers;

use app\modules\admin\components\CrudController;
use app\modules\admin\components\Uploader;
use app\modules\project\models\Project;
use app\modules\project\models\ProjectMedia;
use Yii;
use yii\db\ActiveRecord;
use app\modules\admin\components\PageManager;
use yii\web\UploadedFile;

class ProjectController extends CrudController
{
    private array $galleryErrors = [];

    protected function modelClass(): string
    {
        return Project::class;
    }

    protected function title(): string
    {
        return 'Проекты';
    }

    protected function fields(ActiveRecord $model): array
    {
        return [
            'Name' => ['label' => 'Название', 'required' => true, 'max' => 190, 'wide' => true],
            'Slug' => ['label' => 'Адрес страницы', 'max' => 190, 'placeholder' => 'zagorodnyj-dom-barviha',
                'hint' => 'Латиница, цифры и дефис: /projects/адрес. Пустое поле — составим из названия.'],
            'ObjectType' => ['label' => 'Тип объекта', 'max' => 190, 'placeholder' => 'Загородный дом'],
            'City' => ['label' => 'Город', 'max' => 190],
            'Year' => ['label' => 'Год', 'type' => 'number', 'nullable' => true],
            'Area' => ['label' => 'Площадь', 'max' => 64, 'placeholder' => '42 м²'],
            'ShortDescription' => ['label' => 'Краткое описание (в карточке)', 'type' => 'textarea', 'rows' => 3, 'max' => 500, 'wide' => true],
            'Task' => ['label' => 'Задача', 'type' => 'textarea', 'rows' => 5, 'wide' => true],
            'Solution' => ['label' => 'Решение', 'type' => 'textarea', 'rows' => 5, 'wide' => true],
            'Description' => ['label' => 'Подробное описание', 'type' => 'textarea', 'rows' => 8, 'wide' => true],
            'CoverId' => ['label' => 'Обложка', 'type' => 'image'],
            'VideoUrl' => ['label' => 'Ссылка на видео', 'max' => 255, 'placeholder' => 'https://rutube.ru/video/…'],
            'SortOrder' => ['label' => 'Порядок', 'type' => 'number', 'default' => 100, 'hint' => 'Меньше число — выше в списке.'],
            'IsPublished' => ['label' => 'Опубликован', 'type' => 'bool', 'default' => 1],
            'IsOnHome' => ['label' => 'Показывать на главной', 'type' => 'bool', 'default' => 0],
            'SeoTitle' => ['label' => 'SEO: заголовок (title)', 'max' => 255, 'wide' => true],
            'SeoDescription' => ['label' => 'SEO: описание (description)', 'type' => 'textarea', 'rows' => 3, 'max' => 500, 'wide' => true],
            'H1' => ['label' => 'SEO: заголовок H1', 'max' => 255, 'wide' => true, 'hint' => 'Пустое поле — используется название.'],
        ];
    }

    protected function columns(): array
    {
        return ['CoverId' => '', 'Name' => 'Название', 'City' => 'Город', 'SortOrder' => 'Порядок',
            'IsOnHome' => 'На главной', 'IsPublished' => 'Опубликован'];
    }

    protected function beforeSave(ActiveRecord $model, array $data, bool $isNew): array
    {
        $slug = strtolower(trim((string) $model->Slug));
        if ($slug === '') {
            $slug = PageManager::slugFromName((string) $model->Name);
        }
        if (!preg_match('/^[a-z0-9]+(-[a-z0-9]+)*$/', $slug)) {
            return ['Slug' => 'Только латинские буквы, цифры и дефис.'];
        }
        $taken = Project::find()->where(['Slug' => $slug])->andFilterWhere(['<>', 'Id', $model->Id])->exists();
        if ($taken) {
            return ['Slug' => 'Такой адрес уже занят другим проектом.'];
        }
        $model->Slug = $slug;

        if ($model->Year !== null && ($model->Year < 1990 || $model->Year > (int) date('Y') + 1)) {
            return ['Year' => 'Проверьте год.'];
        }

        return [];
    }

    /** Gallery: new photos are appended, ticked ones removed, order follows the numbers. */
    protected function afterSave(ActiveRecord $model, bool $isNew): void
    {
        $request = Yii::$app->request;

        $remove = array_map('intval', array_keys((array) $request->post('GalleryRemove', [])));
        if ($remove) {
            ProjectMedia::deleteAll(['ProjectId' => $model->Id, 'Id' => $remove]);
        }
        foreach ((array) $request->post('GalleryOrder', []) as $id => $order) {
            ProjectMedia::updateAll(['SortOrder' => (int) $order], ['ProjectId' => $model->Id, 'Id' => (int) $id]);
        }

        $next = (int) ProjectMedia::find()->where(['ProjectId' => $model->Id])->max('SortOrder');
        foreach (UploadedFile::getInstancesByName('Gallery') as $file) {
            try {
                $media = Uploader::image($file, (string) $model->Name);
                $next += 10;
                (new ProjectMedia(['ProjectId' => $model->Id, 'MediaId' => $media->Id, 'SortOrder' => $next]))->save(false);
            } catch (\DomainException $e) {
                $this->flash($file->name . ': ' . $e->getMessage(), 'error');
            }
        }
    }

    protected function extraView(): ?string
    {
        return '@app/modules/admin/views/crud/_project-gallery';
    }

    protected function publicUrl(ActiveRecord $model): ?string
    {
        return '/projects/' . $model->Slug;
    }
}
