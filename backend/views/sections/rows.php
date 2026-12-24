<?php

/**
 * A heading and numbered rows: a name on the left, an explanation on the right.
 *
 * @var yii\web\View $this
 * @var app\components\ContentBlock $block   Label, Title, Text (optional note beside the heading), Items[Title, Text]
 * @var bool $alt                            lighter background
 */

use app\helpers\Ui;
use yii\helpers\Html;

?>
<section class="section<?= !empty($alt) ? ' section--alt' : '' ?> rows">
    <div class="rows__head" data-reveal>
        <div class="heading">
            <p class="eyebrow"><?= Html::encode($block->Label) ?></p>
            <h2 class="h2"><?= Ui::lines($block->Title) ?></h2>
        </div>
        <?php if ($block->Text): ?>
            <p class="rows__aside"><?= Ui::lines($block->Text) ?></p>
        <?php endif; ?>
    </div>
    <ol class="rows__list" data-reveal>
        <?php foreach ($block->Items as $index => $item): ?>
            <li class="rows__item">
                <span class="rows__num"><?= Ui::num($index + 1) ?></span>
                <h3 class="rows__title"><?= Html::encode($item['Title'] ?? '') ?></h3>
                <p class="rows__text"><?= Ui::lines($item['Text'] ?? '') ?></p>
            </li>
        <?php endforeach; ?>
    </ol>
</section>
