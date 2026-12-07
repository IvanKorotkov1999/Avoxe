<?php

namespace app\modules\lead\services;

/**
 * Classifies where a lead came from: ad channel (UTM), search engine, referrer or direct visit.
 */
class LeadSource
{
    private const SEARCH_ENGINES = [
        'yandex.' => 'Яндекс',
        'ya.ru' => 'Яндекс',
        'google.' => 'Google',
        'bing.com' => 'Bing',
        'go.mail.ru' => 'Mail.ru',
        'duckduckgo.com' => 'DuckDuckGo',
        'rambler.ru' => 'Рамблер',
    ];

    /** @return array{0: string, 1: string} [SourceType, SourceName] */
    public static function classify(string $utmSource, string $utmMedium, string $referrer): array
    {
        if ($utmSource !== '') {
            return ['Ads', trim($utmSource . ($utmMedium !== '' ? " / {$utmMedium}" : ''))];
        }

        $host = strtolower((string) parse_url($referrer, PHP_URL_HOST));
        if ($host === '') {
            return ['Direct', ''];
        }
        $host = preg_replace('/^www\./', '', $host);

        foreach (self::SEARCH_ENGINES as $needle => $name) {
            if (str_contains($host, $needle)) {
                return ['Search', $name];
            }
        }

        return ['Referral', $host];
    }
}
