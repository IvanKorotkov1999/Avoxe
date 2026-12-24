<?php

namespace app\modules\admin\controllers;

use app\components\Content;
use app\modules\admin\components\AdminController;
use app\modules\admin\components\PageManager;
use app\modules\admin\components\Uploader;
use app\modules\page\models\Page;
use app\modules\page\models\PageBlock;
use Yii;
use yii\web\NotFoundHttpException;
use yii\web\Request;
use yii\web\Response;
use yii\web\UploadedFile;

/**
 * Pages of the site: SEO fields and the text blocks the page is made of.
 */
class PageController extends AdminController
{
    public const BLOCK_FIELDS = [
        'Label' => 'Надзаголовок', 'Title' => 'Заголовок', 'Subtitle' => 'Подзаголовок', 'Text' => 'Текст',
        'LinkText' => 'Текст ссылки / кнопки', 'LinkUrl' => 'Адрес ссылки',
    ];
    public const ITEM_KEYS = ['Title' => 'Заголовок', 'Text' => 'Текст', 'Url' => 'Ссылка', 'Label' => 'Метка', 'Value' => 'Значение', 'Photos' => 'Фотографии', 'Chip' => 'Короткое название'];

    /** Readable names of the blocks; a block without a name here is shown by its code. */
    public const BLOCK_NAMES = [
        'Hero' => 'Первый экран', 'About' => 'О компании', 'Services' => 'Услуги', 'Projects' => 'Проекты',
        'Production' => 'Производство', 'Process' => 'Как мы работаем', 'Reviews' => 'Отзывы', 'Faq' => 'Вопросы и ответы',
        'Lead' => 'Форма заявки', 'Stages' => 'Этапы', 'Steps' => 'Шаги', 'Related' => 'Связанные услуги',
        'Brands' => 'Бренды', 'Components' => 'Компоненты', 'Docs' => 'Документация', 'Banner' => 'Баннер',
        'Content' => 'Текст страницы', 'Cycle' => 'Цикл работ', 'Partners' => 'Партнёры и бренды', 'List' => 'Список', 'Scenarios' => 'Сценарии', 'Advantages' => 'Преимущества', 'Cta' => 'Призыв к действию',
        'Makes' => 'Что создаём', 'Catalog' => 'Каталог', 'Choice' => 'Выбор модели', 'Gallery' => 'Галерея', 'History' => 'История компании',
        'Intro' => 'Вступление', 'Cover' => 'Что покрывает гарантия', 'Terms' => 'Условия', 'Geography' => 'География',
    ];
    /** Blocks whose items are named differently. */
    private const BLOCK_ITEM_KEYS = ['Faq' => ['Title' => 'Вопрос', 'Text' => 'Ответ']];
    /** Blocks shared by many pages are declared first by the views but sit at the bottom of the page. */
    private const LAST_BLOCKS = ['Lead', 'Faq'];

    public function actionIndex(): string
    {
        return $this->render('index', ['pages' => Page::find()->orderBy('Id')->all()]);
    }

    /** A new text page: heading plus free text, edited afterwards like any other page. */
    public function actionCreate(): string|Response
    {
        $values = ['Name' => '', 'Slug' => '', 'InMenu' => '0'];
        $errors = [];

        if (Yii::$app->request->isPost) {
            $data = (array) Yii::$app->request->post('F', []);
            $values['Name'] = mb_substr(trim((string) ($data['Name'] ?? '')), 0, 190);
            $values['Slug'] = strtolower(trim((string) ($data['Slug'] ?? ''), " /\t"));
            $values['InMenu'] = !empty($data['InMenu']) ? '1' : '0';

            if ($values['Name'] === '') {
                $errors['Name'] = 'Заполните поле.';
            }
            if ($values['Slug'] === '') {
                $values['Slug'] = PageManager::slugFromName($values['Name']);
            }
            if (!isset($errors['Name']) && ($error = PageManager::slugError($values['Slug'])) !== null) {
                $errors['Slug'] = $error;
            }
            if (!$errors) {
                $page = PageManager::create($values['Name'], $values['Slug'], 'text');
                if ($values['InMenu'] === '1') {
                    PageManager::addToMenu($page, $values['Name'], null);
                }
                Yii::$app->cache->flush();
                $this->flash('Страница создана. Заполните её текст и SEO-поля.');

                return $this->redirect(['update', 'id' => $page->Id]);
            }
            $this->flash('Проверьте отмеченные поля.', 'error');
        }

        return $this->render('create', ['values' => $values, 'errors' => $errors]);
    }

    public function actionDelete(int $id): Response
    {
        $this->requirePost();
        $page = Page::findOne($id);
        if ($page === null) {
            throw new NotFoundHttpException('Страница не найдена.');
        }
        if (PageManager::isProtected($page)) {
            $this->flash('Эту страницу удалить нельзя: без неё сайт не работает. Её можно только редактировать.', 'error');

            return $this->redirect(['update', 'id' => $id]);
        }
        PageManager::delete($page);
        Yii::$app->cache->flush();
        $this->flash('Страница «' . $page->Name . '» удалена вместе со ссылками на неё в меню.');

        return $this->redirect(['index']);
    }

    public function actionUpdate(int $id): string|Response
    {
        $page = Page::findOne($id);
        if ($page === null) {
            throw new NotFoundHttpException('Страница не найдена.');
        }
        $errors = [];

        if (Yii::$app->request->isPost) {
            $errors = $this->save($page);
            if (!$errors) {
                Yii::$app->cache->flush();
                $this->flash('Страница сохранена.');

                return $this->redirect(['update', 'id' => $id]);
            }
            $this->flash('Проверьте отмеченные поля.', 'error');
        }

        $declared = $this->declaredBlocks($page);
        $stored = PageBlock::find()->where(['PageId' => $page->Id])->indexBy('Code')->all();

        uksort($declared, static fn ($a, $b) => in_array($a, self::LAST_BLOCKS, true) <=> in_array($b, self::LAST_BLOCKS, true));

        $blocks = [];
        foreach ($declared as $code => $defaults) {
            $row = $stored[$code] ?? null;
            $items = $row ? (is_string($row->Items) ? json_decode($row->Items, true) : $row->Items) : null;
            $values = [];
            foreach (self::BLOCK_FIELDS as $field => $_) {
                $default = (string) ($defaults[$field] ?? '');
                $saved = $row ? (string) $row->$field : '';
                if (array_key_exists($field, $defaults) || $saved !== '') {
                    $values[$field] = $saved !== '' ? $saved : $default;
                }
            }
            $defaultItems = array_values(array_filter((array) ($defaults['Items'] ?? []), 'is_array'));
            $blocks[$code] = [
                'values' => $values,
                'items' => !empty($items) ? array_values($items) : $defaultItems,
                'itemKeys' => $this->itemKeys($defaultItems ?: (array) $items, (string) $code),
                'isEdited' => $row !== null,
            ];
        }

        return $this->render('update', [
            'page' => $page,
            'blocks' => $blocks,
            'errors' => $errors,
            'canDelete' => !PageManager::isProtected($page),
            'service' => PageManager::serviceOf($page),
        ]);
    }

    /** @return array<string, string> errors */
    private function save(Page $page): array
    {
        $request = Yii::$app->request;
        $data = (array) $request->post('F', []);
        $errors = [];
        $limits = ['Name' => 190, 'SeoTitle' => 255, 'SeoDescription' => 500, 'H1' => 255];

        foreach ($limits as $attribute => $max) {
            $value = trim((string) ($data[$attribute] ?? ''));
            if (mb_strlen($value) > $max) {
                $errors[$attribute] = "Не длиннее $max символов.";
            }
            $page->$attribute = $value;
        }
        if ($page->Name === '') {
            $errors['Name'] = 'Заполните поле.';
        }
        // The address of built-in sections is fixed in the site code; other pages may be moved.
        if (!PageManager::isProtected($page) && $page->Slug !== '' && isset($data['Slug'])) {
            $slug = strtolower(trim((string) $data['Slug'], " /\t"));
            if (PageManager::serviceOf($page) !== null && !str_starts_with($slug, 'services/')) {
                $errors['Slug'] = 'Адрес страницы услуги должен начинаться с services/.';
            } elseif (($error = PageManager::slugError($slug, $page->Id)) !== null) {
                $errors['Slug'] = $error;
            } elseif (!$errors) {
                PageManager::changeSlug($page, $slug);
            }
        }
        // The home page must always stay available.
        $page->IsPublished = $page->Slug === '' ? 1 : (int) !empty($data['IsPublished']);

        $file = UploadedFile::getInstanceByName('F_OgImageId');
        if ($file !== null) {
            try {
                $page->OgImageId = Uploader::image($file)->Id;
            } catch (\DomainException $e) {
                $errors['OgImageId'] = $e->getMessage();
            }
        } elseif (!empty($request->post('Remove')['OgImageId'] ?? null)) {
            $page->OgImageId = null;
        }
        if ($errors) {
            return $errors;
        }

        $now = date('Y-m-d H:i:s');
        $page->UpdatedAt = $now;
        $page->save(false);

        foreach ((array) $request->post('Blocks', []) as $code => $input) {
            if (!is_array($input) || !preg_match('/^\w{1,64}$/', (string) $code)) {
                continue;
            }
            $block = PageBlock::findOne(['PageId' => $page->Id, 'Code' => $code]);
            if (!empty($input['Reset'])) {
                $block?->delete();
                continue;
            }
            $block ??= new PageBlock(['PageId' => $page->Id, 'Code' => $code, 'Type' => 'Text']);
            foreach (self::BLOCK_FIELDS as $field => $_) {
                $max = $field === 'Text' ? 20000 : ($field === 'LinkUrl' ? 255 : ($field === 'Label' || $field === 'LinkText' ? 190 : 500));
                $block->$field = mb_substr(trim(str_replace("\r\n", "\n", (string) ($input[$field] ?? ''))), 0, $max);
            }
            $items = [];
            foreach ((array) ($input['Items'] ?? []) as $index => $item) {
                if (!is_array($item)) {
                    continue;
                }
                $clean = [];
                foreach ($item as $key => $value) {
                    if (preg_match('/^\w{1,32}$/', (string) $key) && is_string($value)) {
                        $clean[$key] = mb_substr(trim(str_replace("\r\n", "\n", $value)), 0, $key === 'Photos' ? 8000 : 2000);
                    }
                }
                // New photos of the item are appended to the ones kept in the form.
                foreach (UploadedFile::getInstancesByName("Blocks[$code][Items][$index][Upload]") as $file) {
                    try {
                        $clean['Photos'] = trim(($clean['Photos'] ?? '') . "\n" . Uploader::image($file, (string) ($clean['Title'] ?? ''))->getUrl());
                    } catch (\DomainException $e) {
                        $errors['Blocks'] = $file->name . ': ' . $e->getMessage();
                    }
                }
                if (implode('', $clean) !== '') {
                    $items[] = $clean;
                }
            }
            $block->Items = $items ?: null;
            $block->UpdatedAt = $now;
            $block->save(false);
        }

        return $errors;
    }

    /**
     * Renders the public page once (the output is thrown away) to learn which blocks its
     * view declares and what they say by default.
     *
     * @return array<string, array> block code => defaults
     */
    private function declaredBlocks(Page $page): array
    {
        Content::$declared = [];
        $level = ob_get_level();
        try {
            $probe = new Request(['pathInfo' => $page->Slug, 'baseUrl' => '', 'scriptUrl' => '/index.php']);
            $route = Yii::$app->urlManager->parseRequest($probe);
            if ($route !== false) {
                Yii::$app->runAction($route[0], $route[1]);
            }
        } catch (\Throwable $e) {
            Yii::warning('Cannot read blocks of page ' . $page->Code . ': ' . $e->getMessage(), __METHOD__);
        } finally {
            while (ob_get_level() > $level) {
                ob_end_clean();
            }
            // The public page registered its own title and meta tags; start the CMS page from a clean view.
            Yii::$app->set('view', ['class' => \yii\web\View::class]);
            $this->setView(Yii::$app->getView());
        }

        return Content::$declared[$page->Id] ?? [];
    }

    /** @return array<string, string> key => label for the columns of repeated items */
    private function itemKeys(array $items, string $code = ''): array
    {
        $keys = [];
        foreach ($items as $item) {
            foreach (array_keys((array) $item) as $key) {
                $keys[$key] = self::BLOCK_ITEM_KEYS[$code][$key] ?? self::ITEM_KEYS[$key] ?? $key;
            }
        }
        return $keys;
    }
}
