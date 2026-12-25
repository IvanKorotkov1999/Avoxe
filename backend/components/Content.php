<?php

namespace app\components;

use app\modules\page\models\Page;
use app\modules\page\models\PageBlock;

/**
 * Editable page blocks.
 *
 * A view declares the block with the texts from the design as defaults; as soon as
 * the block is edited in the CMS, the stored values take precedence:
 *
 *   $hero = Content::block($page, 'Hero', ['Title' => 'Кинотеатр, созданный для вас']);
 *   echo Html::encode($hero->Title);
 */
class Content
{
    private const FIELDS = ['Label', 'Title', 'Subtitle', 'Text', 'LinkText', 'LinkUrl', 'Items'];

    /** @var array<int, array<string, PageBlock>> */
    private static array $loaded = [];

    /**
     * Blocks declared by the views during this request: page id => block code => design defaults.
     * The CMS renders a page once to learn which blocks it has and what they say by default.
     *
     * @var array<int, array<string, array>>
     */
    public static array $declared = [];

    public static function block(?Page $page, string $code, array $defaults = []): object
    {
        $block = (object) array_merge(
            array_fill_keys(self::FIELDS, ''),
            ['Items' => [], 'IsVisible' => true, 'Media' => null],
            $defaults
        );

        // Remembered for blocks whose default items are known only where they are rendered.
        $block->Owner = $page;
        $block->Code = $code;

        if ($page) {
            // A view may declare a block twice (shared defaults, then its own): the later texts win.
            self::$declared[$page->Id][$code] = array_merge(self::$declared[$page->Id][$code] ?? [], $defaults);
        }

        $stored = $page ? (self::blocksOf($page)[$code] ?? null) : null;
        if ($stored === null) {
            return $block;
        }

        foreach (self::FIELDS as $field) {
            $value = $stored->$field;
            if ($field === 'Items') {
                $value = is_string($value) ? json_decode($value, true) : $value;
                if (!empty($value)) {
                    $block->Items = $value;
                }
            } elseif ($value !== null && $value !== '') {
                $block->$field = $value;
            }
        }
        $block->IsVisible = (bool) $stored->IsVisible;
        $block->Media = $stored->media;

        return $block;
    }

    /**
     * Items of a block whose defaults come from a shared list (the questions of the FAQ section):
     * the page shows the shared list until its own items are saved in the CMS.
     *
     * @param array<int, array<string, string>> $defaults
     * @return array<int, array<string, string>>
     */
    public static function items(object $block, array $defaults): array
    {
        $page = $block->Owner ?? null;
        if ($page && !isset(self::$declared[$page->Id][$block->Code]['Items'])) {
            self::$declared[$page->Id][$block->Code]['Items'] = $defaults;
        }

        return $block->Items ?: $defaults;
    }

    /** @return array<string, PageBlock> */
    private static function blocksOf(Page $page): array
    {
        return self::$loaded[$page->Id] ??= PageBlock::find()
            ->where(['PageId' => $page->Id])
            ->with('media')
            ->indexBy('Code')
            ->all();
    }
}
