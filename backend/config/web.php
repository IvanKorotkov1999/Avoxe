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
        'admin' => app\modules\admin\Module::class,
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
        'user' => [
            'identityClass' => app\modules\user\models\User::class,
            'loginUrl' => ['/admin/auth/login'],
            'enableAutoLogin' => true,
            'identityCookie' => ['name' => '_avoxe_identity', 'httpOnly' => true, 'sameSite' => 'Lax'],
        ],
        'session' => [
            'name' => 'AVOXESESSID',
            'cookieParams' => ['httponly' => true, 'samesite' => 'Lax'],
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
                'admin' => 'admin/dashboard/index',
                'admin/<action:(login|logout|setup)>' => 'admin/auth/<action>',
                'admin/<controller:[\w\-]+>' => 'admin/<controller>/index',
                'admin/<controller:[\w\-]+>/<action:[\w\-]+>' => 'admin/<controller>/<action>',
                'services' => 'service/default/index',
                'services/<slug:[\w\-]+>' => 'service/default/view',
                'projects' => 'project/default/index',
                'projects/<slug:[\w\-]+>' => 'project/default/view',
                'blog' => 'blog/default/blog',
                'blog/<slug:[\w\-]+>' => 'blog/default/news',
                'articles' => 'blog/default/articles',
                'articles/<slug:[\w\-]+>' => 'blog/default/article',
                // Any other address is a CMS page looked up by its slug.
                '<slug:[\w\-/]+>' => 'page/default/view',
            ],
        ],
    ],
]);
