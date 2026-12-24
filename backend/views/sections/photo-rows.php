<?php

/**
 * Rows of photos that reach the edge of the page, with the caption on alternating sides.
 * Two photos are visible at a time; the chevron shows the next ones and "Галерея" opens all of them.
 *
 * @var yii\web\View $this
 * @var object $block      optional Label and Title, Items[Title, Text, Photos]
 * @var bool $flipFirst    the first row has the caption on the right
 * @var string $mod        optional extra class of the section
 */

use app\helpers\Ui;
use yii\helpers\Html;
use yii\helpers\Json;

$offset = empty($flipFirst) ? 0 : 1;
?>
<section class="section makes<?= !empty($mod) ? ' ' . $mod : '' ?>">
    <?php if ($block->Title): ?>
        <div class="makes__head" data-reveal>
            <div class="heading">
                <p class="eyebrow"><?= Html::encode($block->Label) ?></p>
                <h2 class="h2"><?= Ui::lines($block->Title) ?></h2>
            </div>
            <?php if (!empty($anchor)): ?>
                <nav class="chips makes__chips" aria-label="<?= Html::encode($block->Label) ?>">
                    <?php foreach ($block->Items as $index => $item): ?>
                        <a class="chip" href="#<?= Html::encode($anchor) ?>-<?= $index + 1 ?>"><?= Html::encode(str_replace("\n", ' ', $item['Chip'] ?? '') ?: str_replace("\n", ' ', $item['Title'] ?? '')) ?></a>
                    <?php endforeach; ?>
                </nav>
            <?php endif; ?>
        </div>
    <?php endif; ?>
    <div class="makes__rows">
        <?php foreach ($block->Items as $index => $item): ?>
            <?php
            $photos = Ui::photos($item['Photos'] ?? '');
            $title = (string) ($item['Title'] ?? '');
            $gallery = Json::htmlEncode($photos);
            ?>
            <article class="makes__row<?= ($index + $offset) % 2 ? ' makes__row--flip' : '' ?>"<?= !empty($anchor) ? ' id="' . Html::encode($anchor) . '-' . ($index + 1) . '"' : '' ?> data-reveal data-pair-slider>
                <div class="makes__info">
                    <div class="makes__copy">
                        <h3 class="makes__title"><?= Ui::lines($title) ?></h3>
                        <p class="makes__text"><?= Html::encode($item['Text'] ?? '') ?></p>
                        <?php if ($photos): ?>
                            <button class="link-arrow makes__gallery" type="button" data-gallery="<?= Html::encode($gallery) ?>" aria-label="Галерея: <?= Html::encode($title) ?>">
                                <span>Галерея</span>
                                <svg viewBox="0 0 14 14" fill="none" aria-hidden="true"><circle cx="6" cy="6" r="4.6" stroke="currentColor" stroke-width="1.2"/><path d="M9.5 9.5 13 13M4 6h4M6 4v4" stroke="currentColor" stroke-width="1.2"/></svg>
                            </button>
                        <?php endif; ?>
                    </div>
                    <button class="makes__chevron<?= count($photos) > 2 ? '' : ' is-static' ?>" type="button" data-pair-next aria-label="Следующие фото"<?= count($photos) > 2 ? '' : ' tabindex="-1" aria-hidden="true"' ?>>
                        <svg viewBox="0 0 14 24" fill="none" aria-hidden="true"><path d="M1 1l12 11L1 23" stroke="currentColor"/></svg>
                    </button>
                </div>
                <div class="makes__photos" data-pair-track>
                    <?php foreach ($photos as $number => $photo): ?>
                        <button class="makes__photo" type="button" data-gallery="<?= Html::encode($gallery) ?>" data-gallery-index="<?= $number ?>" aria-label="<?= Html::encode($title) ?> — фото <?= $number + 1 ?>">
                            <img src="<?= Html::encode($photo) ?>" alt="<?= Html::encode($title) ?>" loading="lazy">
                        </button>
                    <?php endforeach; ?>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</section>
