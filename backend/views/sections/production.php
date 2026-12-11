<?php

/**
 * "Own production" section: photo on the left, list of product directions on the right.
 *
 * @var yii\web\View $this
 * @var object $block       Label, Title, Text, LinkText, LinkUrl, Items[Title, Text, Url]
 * @var string $image       optional file in frontend/public/img (default: the recliner)
 * @var string $imageAlt    optional alt text
 * @var float $imageOpacity optional opacity of the photo
 * @var string $mod         optional extra class of the section
 * @var string $titleClass  optional size modifier of the title
 */

use app\helpers\Ui;
use yii\helpers\Html;
$image ??= 'production-recliner.webp';
$imageAlt ??= 'Кресла-реклайнеры AVOXE CINEMA';
$titleClass ??= 'h2--68';
?>
<section class="section production<?= !empty($mod) ? ' ' . $mod : '' ?>">
    <img class="production__image<?= $image === 'production-recliner.webp' ? '' : ' production__image--contain' ?>" src="<?= Ui::staticUrl($image) ?>" alt="<?= Html::encode($imageAlt) ?>" loading="lazy" data-reveal<?= isset($imageOpacity) ? ' style="opacity: ' . $imageOpacity . '"' : '' ?>>
    <div class="production__body" data-reveal>
        <p class="eyebrow"><?= Html::encode($block->Label) ?></p>
        <h2 class="h2 <?= $titleClass ?>"><?= Ui::lines($block->Title) ?></h2>
        <p class="text production__text"><?= Html::encode($block->Text) ?></p>
        <ul class="production__list">
            <?php foreach ($block->Items as $index => $item): ?>
                <li>
                    <a class="production__row" href="<?= Html::encode($item['Url'] ?? $block->LinkUrl) ?>">
                        <span class="num"><?= Ui::num($index + 1) ?></span>
                        <span>
                            <span class="feature__title" style="display:block"><?= Html::encode($item['Title']) ?></span>
                            <span class="feature__text" style="display:block"><?= Html::encode($item['Text']) ?></span>
                        </span>
                        <?= Ui::arrow() ?>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
        <?php if ($block->LinkText): ?>
            <div class="section__more"><?= Ui::linkArrow($block->LinkText, $block->LinkUrl) ?></div>
        <?php endif; ?>
    </div>
</section>
