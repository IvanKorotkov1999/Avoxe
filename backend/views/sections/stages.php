<?php

/**
 * Numbered stages in four columns with a heading and a side note.
 *
 * @var yii\web\View $this
 * @var object $block   Label, Title, Text, Items[Title, Text], optional LinkText/LinkUrl
 * @var bool $alt       lighter background
 * @var string $mod     optional extra class of the section
 * @var bool $plain     optional: numbers without the word "Этап"
 */

use app\helpers\Ui;
use yii\helpers\Html;
?>
<section class="section<?= !empty($alt) ? ' section--alt' : '' ?> cycle<?= !empty($mod) ? ' ' . $mod : '' ?>">
    <div class="cycle__head" data-reveal>
        <div class="heading">
            <p class="eyebrow"><?= Html::encode($block->Label) ?></p>
            <h2 class="h2"><?= Ui::lines($block->Title) ?></h2>
        </div>
        <?php if ($block->Text): ?>
            <p class="cycle__note"><?= Html::encode($block->Text) ?></p>
        <?php endif; ?>
    </div>
    <ol class="cycle__grid<?= count($block->Items) < 5 ? ' cycle__grid--single' : (count($block->Items) === 5 ? ' cycle__grid--five' : '') ?>">
        <?php foreach ($block->Items as $index => $item): ?>
            <li class="cycle__stage" data-reveal style="--reveal-order: <?= $index % 4 ?>">
                <span class="cycle__label"><?= empty($plain) ? 'Этап ' : '' ?><?= Ui::num($index + 1) ?></span>
                <h3 class="feature__title"><?= Html::encode($item['Title']) ?></h3>
                <p class="feature__text"><?= Html::encode($item['Text']) ?></p>
            </li>
        <?php endforeach; ?>
    </ol>
    <?php if ($block->LinkText): ?>
        <div class="section__more"><?= Ui::linkArrow($block->LinkText, $block->LinkUrl) ?></div>
    <?php endif; ?>
</section>
