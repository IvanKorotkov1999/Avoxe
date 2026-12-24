<?php

/**
 * A heading and a grid of short numbered facts.
 *
 * @var yii\web\View $this
 * @var app\components\ContentBlock $block   Label, Title, Text, Items[Title, Text]
 * @var int $columns                         2 or 4 columns on desktop
 * @var bool $alt                            lighter background
 */

use app\helpers\Ui;
use yii\helpers\Html;

$columns = $columns ?? 2;
?>
<section class="section<?= !empty($alt) ? ' section--alt' : '' ?> facts">
    <div class="heading" data-reveal>
        <p class="eyebrow"><?= Html::encode($block->Label) ?></p>
        <h2 class="h2"><?= Ui::lines($block->Title) ?></h2>
        <?php if ($block->Text): ?>
            <p class="facts__text"><?= Ui::lines($block->Text) ?></p>
        <?php endif; ?>
    </div>
    <ol class="facts__grid facts__grid--<?= (int) $columns ?>" data-reveal>
        <?php foreach ($block->Items as $index => $item): ?>
            <li class="facts__item">
                <span class="facts__num"><?= Ui::num($index + 1) ?></span>
                <div>
                    <h3 class="facts__title"><?= Html::encode($item['Title'] ?? '') ?></h3>
                    <p class="facts__note"><?= Ui::lines($item['Text'] ?? '') ?></p>
                </div>
            </li>
        <?php endforeach; ?>
    </ol>
</section>
