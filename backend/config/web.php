<?php

$common = require __DIR__ . '/common.php';
$local = $common['local'];

return yii\helpers\ArrayHelper::merge($common['config'], [
    'id' => 'avoxe',
    'defaultRoute' => 'page/default/home',
    'modules' => [
        'page' => app\modules\page\Module::class,
        'project' => app\modules\project\Module::class,
        'service' => app\modules\service\Module::class,
        'catalog' => app\modules\catalog\Module::class,
        'blog' => app\modules\blog\Module::class,
        'lead' => app\modules\lead\Module::class,
        'media' => app\modules\media\Module::class,
        'user' => app\modules\user\Module::class,
        'setting' => app\modules\setting\Module::class,
    ],
    'components' => [
        'request' => [
            // Requests reach web/ through a rewrite from the site root,
            // so the public base URL is always the domain root.
            'baseUrl' => '',
            'cookieValidationKey' => $local['cookieValidationKey'] ?? 'dev-only-insecure-key',
            'parsers' => [
                'application/json' => yii\web\JsonParser::class,
            ],
        ],
        'errorHandler' => [
            'errorAction' => 'page/default/error',
        ],
        'assetManager' => [
            // Frontend assets are built by Vite; Yii bundles are not used.
            'bundles' => false,
        ],
        'vite' => app\components\Vite::class,
        'settings' => app\components\Settings::class,
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'enableStrictParsing' => true,
            'rules' => [
                '' => 'page/default/home',
                'robots.txt' => 'page/system/robots',
                'sitemap.xml' => 'page/system/sitemap',
                'api/health' => 'page/system/health',
                'POST api/system/migrate' => 'page/system/migrate',
                'POST api/lead' => 'lead/api/create',
                'services' => 'service/default/index',
                'services/<slug:[\w\-]+>' => 'service/default/view',
                'projects' => 'project/default/index',
                'projects/<slug:[\w\-]+>' => 'project/default/view',
                // Any other address is a CMS page looked up by its slug.
                '<slug:[\w\-/]+>' => 'page/default/view',
            ],
        ],
    ],
]);
