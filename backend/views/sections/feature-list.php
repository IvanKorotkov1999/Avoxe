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
        <img class="feature-list__image" src="<?= Ui::staticUrl($image) ?>" alt="" loading="lazy" data-reveal<?= isset($imageOpacity) ? ' style="opacity: ' . $imageOpacity . '"' : '' ?>>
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
