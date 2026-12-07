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

    public static function block(?Page $page, string $code, array $defaults = []): object
    {
        $block = (object) array_merge(
            array_fill_keys(self::FIELDS, ''),
            ['Items' => [], 'IsVisible' => true, 'Media' => null],
            $defaults
        );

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
