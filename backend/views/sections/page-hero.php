<?php

/**
 * Hero of an inner page: photo, breadcrumbs, H1, intro and a call to action.
 *
 * @var yii\web\View $this
 * @var object $block      Title, Text, LinkText, LinkUrl
 * @var string $title      H1 text
 * @var string|null $image file name in frontend/public/img; without it the hero has a plain lined background
 * @var string $art        optional decorative picture on the right of a plain hero (file name)
 * @var string $aside      optional HTML shown on the right, e.g. a form
 * @var string $mod        optional extra class
 * @var string $imageUrl   optional address of an uploaded photo, used instead of $image
 * @var array $crumbs      [[label, url|null], ...] without the home page
 * @var string $position   optional CSS object-position of the photo
 * @var float $zoom        optional zoom of the photo (1 = fit)
 * @var array $shade       optional [start %, end opacity] of the left-to-right shade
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
$style = array_filter([
    'object-position' => $position ?? null,
    '--zoom' => $zoom ?? null,
    'transform-origin' => isset($zoom) ? ($position ?? null) : null,
]);
$shadeStyle = isset($shade) ? "--shade-from: {$shade[0]}%; --shade-end: {$shade[1]}" : null;
?>
<?php
$hasPhoto = isset($imageUrl) || !empty($image);
$classes = 'hero hero--inner' . ($hasPhoto ? '' : ' hero--plain') . (!empty($aside) ? ' hero--aside' : '') . (!empty($mod) ? ' ' . $mod : '');
?>
<section class="<?= $classes ?>"<?= $shadeStyle ? ' style="' . $shadeStyle . '"' : '' ?>>
    <?php if ($hasPhoto): ?>
        <img class="hero__bg" src="<?= Html::encode($imageUrl ?? Ui::staticUrl($image)) ?>" alt="" fetchpriority="high"<?= $style ? ' style="' . Html::encode(Html::cssStyleFromArray($style)) . '"' : '' ?>>
    <?php elseif (!empty($art)): ?>
        <img class="hero__art" src="<?= Html::encode(Ui::staticUrl($art)) ?>" alt="">
    <?php endif; ?>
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
        <p class="hero__text"><?= Ui::lines($block->Text) ?></p>
        <?php if ($block->LinkText): ?>
            <?= Ui::button($block->LinkText, $block->LinkUrl, ['class' => 'btn--hero btn--underline hero__cta']) ?>
        <?php endif; ?>
    </div>
    <?php if (!empty($aside)): ?>
        <div class="hero__aside"><?= $aside ?></div>
    <?php endif; ?>
    <script type="application/ld+json"><?= Json::htmlEncode($schema) ?></script>
</section>
