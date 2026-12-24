<?php

/**
 * Breadcrumbs with their schema.org markup, for pages without the photo hero.
 *
 * @var yii\web\View $this
 * @var array $crumbs   [[label, url|null], ...] without the home page
 */

use yii\helpers\Html;
use yii\helpers\Json;

$host = Yii::$app->request->hostInfo;
$trail = array_merge([['Главная', '/']], $crumbs);
$last = count($trail) - 1;
$schema = [
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => array_map(static fn ($crumb, $index) => array_filter([
        '@type' => 'ListItem',
        'position' => $index + 1,
        'name' => $crumb[0],
        'item' => isset($crumb[1]) ? $host . $crumb[1] : null,
    ]), $trail, array_keys($trail)),
];
?>
<nav class="crumbs" aria-label="Хлебные крошки">
    <ol>
        <?php foreach ($trail as $index => $crumb): ?>
            <li>
                <?php if ($index < $last && isset($crumb[1])): ?>
                    <a href="<?= Html::encode($crumb[1]) ?>"><?= Html::encode($crumb[0]) ?></a>
                <?php else: ?>
                    <span<?= $index === $last ? ' aria-current="page"' : '' ?>><?= Html::encode($crumb[0]) ?></span>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
    </ol>
</nav>
<script type="application/ld+json"><?= Json::htmlEncode($schema) ?></script>
