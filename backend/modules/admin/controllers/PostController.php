<?php

namespace app\modules\admin\controllers;

use app\modules\admin\components\CrudController;
use app\modules\admin\components\PageManager;
use app\modules\admin\components\Uploader;
use app\modules\blog\models\Post;
use app\modules\blog\models\PostMedia;
use Yii;
use yii\db\ActiveRecord;
use yii\web\UploadedFile;

/** News of the blog and articles of the library. */
class PostController extends CrudController
{
    protected function modelClass(): string
    {
        return Post::class;
    }

    protected function title(): string
    {
        return 'Блог и статьи';
    }

    protected function fields(ActiveRecord $model): array
    {
        return [
            'Title' => ['label' => 'Заголовок', 'required' => true, 'max' => 255, 'wide' => true],
            'Type' => ['label' => 'Раздел', 'type' => 'select', 'default' => Post::TYPE_ARTICLE,
                'options' => [Post::TYPE_ARTICLE => 'Статьи', Post::TYPE_NEWS => 'Блог (новости и события)'],
                'hint' => 'Статьи показываются на странице «Статьи», новости — на странице «Блог».'],
            'Rubric' => ['label' => 'Тема', 'max' => 120, 'placeholder' => 'Проектирование',
                'hint' => 'Короткая подпись над заголовком. По темам работает фильтр на странице «Статьи».'],
            'Slug' => ['label' => 'Адрес страницы', 'max' => 190, 'placeholder' => 'kak-podgotovit-pomeshchenie',
                'hint' => 'Латиница, цифры и дефис. Пустое поле — составим из заголовка.'],
            'PublishedAt' => ['label' => 'Дата публикации', 'type' => 'date',
                'hint' => 'Пустое поле — сегодня. С будущей датой запись появится на сайте в этот день.'],
            'Excerpt' => ['label' => 'Краткое описание', 'type' => 'textarea', 'rows' => 3, 'max' => 1000, 'wide' => true,
                'hint' => 'Показывается в карточке и в начале страницы.'],
            'Content' => ['label' => 'Текст', 'type' => 'textarea', 'rows' => 18, 'wide' => true,
                'hint' => 'Пустая строка — новый абзац. Строка, начинающаяся с «## », — подзаголовок, строки с «- » — список.'],
            'CoverId' => ['label' => 'Главное фото', 'type' => 'image'],
            'IsPublished' => ['label' => 'Опубликовано', 'type' => 'bool', 'default' => 1],
            'SeoTitle' => ['label' => 'SEO: заголовок (title)', 'max' => 255, 'wide' => true],
            'SeoDescription' => ['label' => 'SEO: описание (description)', 'type' => 'textarea', 'rows' => 3, 'max' => 500, 'wide' => true],
            'H1' => ['label' => 'SEO: заголовок H1', 'max' => 255, 'wide' => true, 'hint' => 'Пустое поле — используется заголовок.'],
        ];
    }

    protected function columns(): array
    {
        return ['CoverId' => '', 'Title' => 'Заголовок', 'Type' => 'Раздел', 'Rubric' => 'Тема',
            'PublishedAt' => 'Дата', 'IsPublished' => 'Опубликовано'];
    }

    protected function orderBy(): array
    {
        return ['PublishedAt' => SORT_DESC, 'Id' => SORT_DESC];
    }

    protected function beforeSave(ActiveRecord $model, array $data, bool $isNew): array
    {
        $slug = strtolower(trim((string) $model->Slug));
        if ($slug === '') {
            $slug = PageManager::slugFromName((string) $model->Title);
        }
        if (!preg_match('/^[a-z0-9]+(-[a-z0-9]+)*$/', $slug)) {
            return ['Slug' => 'Только латинские буквы, цифры и дефис.'];
        }
        $taken = Post::find()->where(['Slug' => $slug, 'Type' => $model->Type])->andFilterWhere(['<>', 'Id', $model->Id])->exists();
        if ($taken) {
            return ['Slug' => 'Такой адрес уже занят другой записью этого раздела.'];
        }
        $model->Slug = $slug;
        $model->Rubric = trim((string) $model->Rubric);
        if (!$model->PublishedAt) {
            $model->PublishedAt = date('Y-m-d H:i:s');
        }

        return [];
    }

    /** Gallery: new photos are appended, ticked ones removed, order follows the numbers. */
    protected function afterSave(ActiveRecord $model, bool $isNew): void
    {
        $request = Yii::$app->request;

        $remove = array_map('intval', array_keys((array) $request->post('GalleryRemove', [])));
        if ($remove) {
            PostMedia::deleteAll(['PostId' => $model->Id, 'Id' => $remove]);
        }
        foreach ((array) $request->post('GalleryOrder', []) as $id => $order) {
            PostMedia::updateAll(['SortOrder' => (int) $order], ['PostId' => $model->Id, 'Id' => (int) $id]);
        }

        $next = (int) PostMedia::find()->where(['PostId' => $model->Id])->max('SortOrder');
        foreach (UploadedFile::getInstancesByName('Gallery') as $file) {
            try {
                $media = Uploader::image($file, (string) $model->Title);
                $next += 10;
                (new PostMedia(['PostId' => $model->Id, 'MediaId' => $media->Id, 'SortOrder' => $next]))->save(false);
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
        return $model->getUrl();
    }
}
