<?php

namespace app\modules\admin\components;

use app\modules\page\models\MenuItem;
use app\modules\page\models\Page;
use app\modules\service\models\Service;

/**
 * Creating, renaming and deleting pages together with what depends on them (menu links).
 */
class PageManager
{
    /** Pages the site cannot work without: section roots and the policy linked from every form. */
    private const PROTECTED_CODES = ['Home', 'Projects', 'Services', 'Privacy'];
    /** First path segments taken by the application itself. */
    private const RESERVED = ['admin', 'api', 'dist', 'uploads', 'web', 'index.php', 'robots.txt', 'sitemap.xml'];

    public static function isProtected(Page $page): bool
    {
        return in_array($page->Code, self::PROTECTED_CODES, true);
    }

    /** Russian letters as they are usually written in addresses (ГОСТ-like, without diacritics). */
    private const TRANSLIT = [
        'а' => 'a', 'б' => 'b', 'в' => 'v', 'г' => 'g', 'д' => 'd', 'е' => 'e', 'ё' => 'e', 'ж' => 'zh', 'з' => 'z',
        'и' => 'i', 'й' => 'j', 'к' => 'k', 'л' => 'l', 'м' => 'm', 'н' => 'n', 'о' => 'o', 'п' => 'p', 'р' => 'r',
        'с' => 's', 'т' => 't', 'у' => 'u', 'ф' => 'f', 'х' => 'h', 'ц' => 'c', 'ч' => 'ch', 'ш' => 'sh', 'щ' => 'sch',
        'ъ' => '', 'ы' => 'y', 'ь' => '', 'э' => 'e', 'ю' => 'yu', 'я' => 'ya',
    ];

    /** Own transliteration: the result must not depend on PHP extensions of the hosting. */
    public static function slugFromName(string $name): string
    {
        $slug = strtr(mb_strtolower($name), self::TRANSLIT);
        $slug = preg_replace('/[^a-z0-9]+/', '-', $slug);

        return trim(mb_substr($slug, 0, 120), '-');
    }

    /** @return string|null what is wrong with the address, or null when it can be used */
    public static function slugError(string $slug, ?int $exceptPageId = null): ?string
    {
        if (!preg_match('~^[a-z0-9]+(-[a-z0-9]+)*(/[a-z0-9]+(-[a-z0-9]+)*)*$~', $slug) || mb_strlen($slug) > 190) {
            return 'Только латинские буквы, цифры и дефис, например: o-kompanii.';
        }
        $first = explode('/', $slug)[0];
        if (in_array($first, self::RESERVED, true) || $first === 'projects') {
            return 'Этот адрес занят служебным разделом сайта.';
        }
        if (Page::find()->where(['Slug' => $slug])->andFilterWhere(['<>', 'Id', $exceptPageId])->exists()) {
            return 'Страница с таким адресом уже есть.';
        }
        return null;
    }

    public static function create(string $name, string $slug, string $template): Page
    {
        $now = date('Y-m-d H:i:s');
        $page = new Page([
            // The code only has to be unique; views of built-in pages refer to their own fixed codes.
            'Code' => 'Custom' . date('ymdHis') . random_int(100, 999),
            'Slug' => $slug,
            'Name' => $name,
            'Template' => $template,
            'IsPublished' => 1,
            'IsSystem' => 0,
            'SeoTitle' => $name . ' — AVOXE CINEMA',
            'CreatedAt' => $now,
            'UpdatedAt' => $now,
        ]);
        $page->save(false);

        return $page;
    }

    /** Changes the address and keeps the menu links pointing to the page. */
    public static function changeSlug(Page $page, string $slug): void
    {
        if ($slug === $page->Slug) {
            return;
        }
        MenuItem::updateAll(['Url' => '/' . $slug], ['Url' => '/' . $page->Slug]);
        $page->Slug = $slug;
    }

    /** Deletes the page with its blocks, its service (if any) and the menu links leading to it. */
    public static function delete(Page $page): void
    {
        MenuItem::deleteAll(['Url' => '/' . $page->Slug]);
        // PageBlock and Service rows go with the page (ON DELETE CASCADE).
        $page->delete();
    }

    /** Adds the page to the header menu under the given parent link (e.g. "/services"). */
    public static function addToMenu(Page $page, string $title, ?string $parentUrl): void
    {
        $parent = $parentUrl === null ? null
            : MenuItem::findOne(['Menu' => 'Header', 'ParentId' => null, 'Url' => $parentUrl]);
        if ($parentUrl !== null && $parent === null) {
            return;
        }
        $siblings = MenuItem::find()->where(['Menu' => 'Header', 'ParentId' => $parent?->Id]);
        (new MenuItem([
            'Menu' => 'Header',
            'ParentId' => $parent?->Id,
            'Title' => $title,
            'Url' => '/' . $page->Slug,
            'SortOrder' => (int) $siblings->max('SortOrder') + 10,
            'IsVisible' => 1,
        ]))->save(false);
    }

    public static function serviceOf(Page $page): ?Service
    {
        return Service::findOne(['PageId' => $page->Id]);
    }
}
