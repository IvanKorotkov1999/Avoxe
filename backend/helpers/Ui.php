<?php

namespace app\helpers;

use Yii;
use yii\helpers\Html;

/**
 * Small markup helpers shared by all public views.
 */
class Ui
{
    /** Inlines an SVG file from views/icons so it can be styled with CSS. */
    public static function icon(string $name): string
    {
        static $cache = [];
        if (!isset($cache[$name])) {
            $file = Yii::getAlias("@app/views/icons/{$name}.svg");
            $cache[$name] = is_file($file) ? trim(file_get_contents($file)) : '';
        }
        return $cache[$name];
    }

    /** The "↗" arrow used by buttons, links and cards. */
    public static function arrow(): string
    {
        return '<svg class="icon-arrow" viewBox="0 0 12 12" fill="none" aria-hidden="true">'
            . '<path d="M1.5 10.5 10.5 1.5M3.5 1.5h7v7" stroke="currentColor" stroke-width="1.3"/></svg>';
    }

    public static function caret(): string
    {
        return '<svg class="nav__caret" viewBox="0 0 8 5" aria-hidden="true"><path d="M4 5 0 0h8z" fill="currentColor"/></svg>';
    }

    /** Underlined "more" link with an arrow. */
    public static function linkArrow(string $text, string $url, array $options = []): string
    {
        Html::addCssClass($options, 'link-arrow');
        return Html::a(Html::tag('span', Html::encode($text)) . self::arrow(), $url, $options);
    }

    /** Outlined or solid button rendered as a link. */
    public static function button(string $text, string $url, array $options = []): string
    {
        Html::addCssClass($options, 'btn');
        return Html::a(Html::tag('span', Html::encode($text)) . self::arrow(), $url, $options);
    }

    /** Static image shipped with the frontend build (frontend/public/img). */
    public static function staticUrl(string $file): string
    {
        return '/dist/img/' . ltrim($file, '/');
    }

    /**
     * Photos of a block item: one address per line. A bare file name is a picture shipped with
     * the site, an address starting with "/" is an uploaded one.
     *
     * @return string[] addresses
     */
    public static function photos(?string $list): array
    {
        $photos = [];
        foreach (preg_split('/\s+/', trim((string) $list)) ?: [] as $line) {
            if (preg_match('~^/(uploads|dist/img)/[\w\-./]+$~', $line) && !str_contains($line, '..')) {
                $photos[] = $line;
            } elseif (preg_match('/^[\w\-]+\.(webp|jpg|jpeg|png)$/i', $line)) {
                $photos[] = self::staticUrl($line);
            }
        }
        return $photos;
    }

    /** Converts line breaks of a CMS text into <br>, escaping everything else. */
    public static function lines(?string $text): string
    {
        return nl2br(Html::encode((string) $text), false);
    }

    /**
     * Plain CMS text as HTML: an empty line starts a paragraph, a line starting with "## " is
     * a subheading, lines starting with "- " make a list.
     */
    public static function prose(?string $text): string
    {
        $html = '';
        foreach (preg_split('/\n\s*\n/u', trim(str_replace("\r\n", "\n", (string) $text))) ?: [] as $chunk) {
            $lines = array_values(array_filter(array_map('trim', explode("\n", $chunk)), 'strlen'));
            if (!$lines) {
                continue;
            }
            if (str_starts_with($lines[0], '## ')) {
                $html .= '<h2>' . Html::encode(substr(array_shift($lines), 3)) . '</h2>';
            }
            if ($lines && count(array_filter($lines, static fn ($line) => str_starts_with($line, '- '))) === count($lines)) {
                $html .= '<ul><li>' . implode('</li><li>', array_map(static fn ($line) => Html::encode(substr($line, 2)), $lines)) . '</li></ul>';
            } elseif ($lines) {
                $html .= '<p>' . implode('<br>', array_map([Html::class, 'encode'], $lines)) . '</p>';
            }
        }

        return $html;
    }

    public static function phoneHref(string $phone): string
    {
        $digits = preg_replace('/\D+/', '', $phone);
        if (strlen($digits) === 11 && $digits[0] === '8') {
            $digits = '7' . substr($digits, 1);
        }
        return 'tel:+' . $digits;
    }

    /** Two-digit ordinal: 1 -> "01". */
    public static function num(int $index): string
    {
        return str_pad((string) $index, 2, '0', STR_PAD_LEFT);
    }
}
