<?php

namespace app\modules\admin\controllers;

use app\modules\admin\components\AdminController;
use app\modules\page\models\Faq;
use app\modules\page\models\Page;
use app\modules\page\models\PageBlock;
use Yii;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * Questions and answers of every page that has the FAQ section.
 *
 * The questions are the items of the page's "Faq" block, the same ones the page editor
 * shows; this section only gathers them in one place.
 */
class FaqController extends AdminController
{
    private const BLOCK = 'Faq';
    private const LIMITS = ['Label' => 190, 'Title' => 500, 'Text' => 2000];

    public function actionIndex(): string
    {
        $pages = Page::find()->where(['Id' => array_keys($this->faqPages())])->orderBy('Id')->all();
        $stored = PageBlock::find()->where(['Code' => self::BLOCK, 'PageId' => array_keys($this->faqPages())])->indexBy('PageId')->all();

        $rows = [];
        foreach ($pages as $page) {
            $own = $this->itemsOf($stored[$page->Id] ?? null);
            $rows[] = [
                'page' => $page,
                'isOwn' => (bool) $own,
                'count' => count($own ?: $this->faqPages()[$page->Id]),
            ];
        }

        return $this->render('index', ['rows' => $rows]);
    }

    public function actionUpdate(int $id): string|Response
    {
        $page = Page::findOne($id);
        $defaults = $page ? ($this->declaredBlocks($page)[self::BLOCK] ?? null) : null;
        if ($page === null || $defaults === null) {
            throw new NotFoundHttpException('У этой страницы нет блока с вопросами.');
        }
        $block = PageBlock::findOne(['PageId' => $page->Id, 'Code' => self::BLOCK]);

        if (Yii::$app->request->isPost) {
            $this->save($page, $block, (array) Yii::$app->request->post('B', []));
            Yii::$app->cache->flush();
            $this->flash('Вопросы страницы сохранены.');

            return $this->redirect(['update', 'id' => $id]);
        }

        $own = $this->itemsOf($block);
        $values = [];
        foreach (self::LIMITS as $field => $_) {
            $saved = $block ? (string) $block->$field : '';
            $values[$field] = $saved !== '' ? $saved : (string) ($defaults[$field] ?? '');
        }

        return $this->render('update', [
            'page' => $page,
            'values' => $values,
            'items' => $own ?: array_values((array) ($defaults['Items'] ?? [])),
            'isOwn' => (bool) $own,
        ]);
    }

    private function save(Page $page, ?PageBlock $block, array $input): void
    {
        if (!empty($input['Reset'])) {
            if ($block !== null) {
                $block->Items = null;
                $block->UpdatedAt = date('Y-m-d H:i:s');
                $block->save(false);
            }
            return;
        }

        $block ??= new PageBlock(['PageId' => $page->Id, 'Code' => self::BLOCK, 'Type' => 'Text']);
        foreach (self::LIMITS as $field => $max) {
            $block->$field = mb_substr($this->clean($input[$field] ?? ''), 0, $max);
        }
        $items = [];
        foreach ((array) ($input['Items'] ?? []) as $item) {
            $question = mb_substr($this->clean($item['Title'] ?? ''), 0, 500);
            if ($question !== '') {
                $items[] = ['Title' => $question, 'Text' => mb_substr($this->clean($item['Text'] ?? ''), 0, 5000)];
            }
        }
        $block->Items = $items ?: null;
        $block->UpdatedAt = date('Y-m-d H:i:s');
        $block->save(false);
    }

    private function clean(mixed $value): string
    {
        return is_string($value) ? trim(str_replace("\r\n", "\n", $value)) : '';
    }

    /** @return array<int, array<string, string>> the page's own questions */
    private function itemsOf(?PageBlock $block): array
    {
        $items = $block ? (is_string($block->Items) ? json_decode($block->Items, true) : $block->Items) : null;

        return array_values(array_filter((array) $items, 'is_array'));
    }

    /**
     * Published pages that show the FAQ section, with the questions they show by default.
     * Finding them means rendering every page once, so the answer is kept until content changes.
     *
     * @return array<int, array> page id => default questions
     */
    private function faqPages(): array
    {
        return Yii::$app->cache->getOrSet('admin-faq-pages', function (): array {
            $result = [];
            foreach (Page::find()->where(['IsPublished' => 1])->orderBy('Id')->all() as $page) {
                $block = $this->declaredBlocks($page)[self::BLOCK] ?? null;
                if ($block !== null && isset($block['Items'])) {
                    $result[$page->Id] = array_values($block['Items']);
                }
            }
            return $result;
        }, 600);
    }

    public static function commonCount(): int
    {
        return (int) Faq::find()->where(['IsVisible' => 1])->count();
    }
}
