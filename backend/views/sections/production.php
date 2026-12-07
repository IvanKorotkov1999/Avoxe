<?php

/**
 * "Own production" section: photo on the left, list of product directions on the right.
 *
 * @var yii\web\View $this
 * @var object $block   Label, Title, Text, LinkText, LinkUrl, Items[Title, Text, Url]
 */

use app\helpers\Ui;
use yii\helpers\Html;
?>
<section class="section production">
    <img class="production__image" src="<?= Ui::staticUrl('production-recliner.webp') ?>" alt="Кресла-реклайнеры AVOXE CINEMA" width="1536" height="1024" loading="lazy" data-reveal>
    <div class="production__body" data-reveal>
        <p class="eyebrow"><?= Html::encode($block->Label) ?></p>
        <h2 class="h2 h2--68"><?= Ui::lines($block->Title) ?></h2>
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
        <div class="section__more"><?= Ui::linkArrow($block->LinkText, $block->LinkUrl) ?></div>
    </div>
</section>
