<?php

/**
 * Heading with a side note, an illustration on the left and a numbered list on the right.
 *
 * @var yii\web\View $this
 * @var object $block        Label, Title, Text, Items[Title, Text]
 * @var string $image        file in frontend/public/img
 * @var float $imageOpacity  optional
 * @var string $mod       optional extra class of the section
 * @var bool $tall           the illustration is a tall object photo
 * @var array $drivers       optional speaker cones that "play": [x, y, radius, kind] in pixels of the image
 * @var int[] $imageSize     [width, height] of the image, required with $drivers
 */

use app\helpers\Ui;
use yii\helpers\Html;
?>
<section class="section feature-list<?= !empty($tall) ? ' feature-list--tall' : '' ?><?= !empty($mod) ? ' ' . $mod : '' ?>">
    <div class="cycle__head" data-reveal>
        <div class="heading">
            <p class="eyebrow"><?= Html::encode($block->Label) ?></p>
            <h2 class="h2"><?= Ui::lines($block->Title) ?></h2>
        </div>
        <p class="cycle__note"><?= Html::encode($block->Text) ?></p>
    </div>
    <div class="feature-list__body">
        <?php $opacity = isset($imageOpacity) ? ' style="opacity: ' . $imageOpacity . '"' : ''; ?>
        <?php if (!empty($drivers)): ?>
            <?php [$imageWidth, $imageHeight] = $imageSize; ?>
            <div class="feature-list__image speakers" data-reveal<?= $opacity ?>>
                <div class="speakers__stage" style="aspect-ratio: <?= $imageWidth ?> / <?= $imageHeight ?>">
                    <img src="<?= Ui::staticUrl($image) ?>" alt="" loading="lazy">
                    <?php foreach ($drivers as [$x, $y, $radius, $kind]): ?>
                        <?php
                        $box = sprintf(
                            'left:%.3F%%;top:%.3F%%;width:%.3F%%',
                            ($x - $radius) / $imageWidth * 100,
                            ($y - $radius) / $imageHeight * 100,
                            2 * $radius / $imageWidth * 100
                        );
                        $picture = sprintf(
                            'background-image:url(%s);background-size:%.2F%%;background-position:%.3F%% %.3F%%',
                            Ui::staticUrl($image),
                            $imageWidth / (2 * $radius) * 100,
                            ($x - $radius) / ($imageWidth - 2 * $radius) * 100,
                            ($y - $radius) / ($imageHeight - 2 * $radius) * 100
                        );
                        ?>
                        <span class="speakers__wave speakers__wave--<?= $kind ?>" style="<?= $box ?>"></span>
                        <span class="speakers__cone speakers__cone--<?= $kind ?>" style="<?= $box ?>;<?= Html::encode($picture) ?>"></span>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php else: ?>
            <img class="feature-list__image" src="<?= Ui::staticUrl($image) ?>" alt="" loading="lazy" data-reveal<?= $opacity ?>>
        <?php endif; ?>
        <ol class="feature-list__items" data-reveal>
            <?php foreach ($block->Items as $index => $item): ?>
                <li class="feature-list__item">
                    <span class="num"><?= Ui::num($index + 1) ?></span>
                    <div>
                        <h3 class="feature__title"><?= Html::encode($item['Title']) ?></h3>
                        <p class="feature__text"><?= Html::encode($item['Text']) ?></p>
                    </div>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>
