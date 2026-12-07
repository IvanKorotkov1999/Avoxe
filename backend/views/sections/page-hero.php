<?php

/**
 * Hero of an inner page: photo, breadcrumbs, H1, intro and a call to action.
 *
 * @var yii\web\View $this
 * @var object $block      Title, Text, LinkText, LinkUrl
 * @var string $title      H1 text
 * @var string $image      file name in frontend/public/img
 * @var array $crumbs      [[label, url|null], ...] without the home page
 * @var string $position   optional CSS object-position of the photo
 */

use app\helpers\Ui;
use yii\helpers\Html;
use yii\helpers\Json;

$host = Yii::$app->request->hostInfo;
$trail = array_merge([['Главная', '/']], $crumbs);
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
$last = count($trail) - 1;
?>
<section class="hero hero--inner">
    <img class="hero__bg" src="<?= Ui::staticUrl($image) ?>" alt="" fetchpriority="high"<?= isset($position) ? ' style="object-position: ' . Html::encode($position) . '"' : '' ?>>
    <div class="hero__content">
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
        <h1 class="h1 hero__title"><?= Ui::lines($title) ?></h1>
        <p class="hero__text"><?= Html::encode($block->Text) ?></p>
        <?= Ui::button($block->LinkText, $block->LinkUrl, ['class' => 'btn--hero btn--underline hero__cta']) ?>
    </div>
    <script type="application/ld+json"><?= Json::htmlEncode($schema) ?></script>
</section>
