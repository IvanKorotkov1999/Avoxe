<?php

/**
 * Thank-you letters slider.
 *
 * @var yii\web\View $this
 * @var object $block
 * @var app\modules\page\models\Review[] $items
 */

use app\helpers\Ui;
use yii\helpers\Html;

if (!$items) {
    return;
}
?>
<section class="section reviews" data-slider>
    <div class="heading" data-reveal>
        <p class="eyebrow"><?= Html::encode($block->Label) ?></p>
        <h2 class="h2 reviews__title"><?= Ui::lines($block->Title) ?></h2>
    </div>
    <div class="reviews__viewport" data-reveal>
        <ul class="reviews__track" data-slider-track>
            <?php foreach ($items as $index => $item): ?>
                <?php $scan = $item->scan?->getUrl(); ?>
                <li class="reviews__item">
                    <?php if ($scan): ?>
                        <button class="frame reviews__scan" type="button" data-lightbox="<?= Html::encode($scan) ?>" aria-label="<?= Html::encode($item->Title) ?> — открыть скан">
                            <img src="<?= Html::encode($scan) ?>" alt="<?= Html::encode($item->Title) ?>" loading="lazy">
                            <?= Ui::icon('search-eye') ?>
                        </button>
                    <?php else: ?>
                        <div class="frame reviews__scan" style="cursor: default"><?= Ui::icon('search-eye') ?></div>
                    <?php endif; ?>
                    <span class="num reviews__num"><?= Ui::num($index + 1) ?></span>
                    <h3 class="reviews__name"><?= Html::encode($item->Title) ?></h3>
                    <p class="reviews__date"><?= Html::encode($item->Author ?: ($item->ReviewDate ? Yii::$app->formatter->asDate($item->ReviewDate, 'long') : 'Дата')) ?></p>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
    <div class="pager" data-slider-pager hidden></div>
</section>
