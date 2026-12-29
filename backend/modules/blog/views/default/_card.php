<?php

/**
 * Card of an article: photo on top, texts below. Used in the "knowledge" rows.
 *
 * @var yii\web\View $this
 * @var app\modules\blog\models\Post $post
 * @var int $index
 */

use app\helpers\Ui;
use yii\helpers\Html;

?>
<a class="post-card" href="<?= Html::encode($post->getUrl()) ?>" data-reveal style="--reveal-order: <?= $index ?>">
    <span class="frame post-card__media">
        <?php if ($post->cover): ?>
            <img src="<?= Html::encode($post->cover->getUrl()) ?>" alt="<?= Html::encode($post->cover->Alt ?: $post->Title) ?>" loading="lazy">
        <?php endif; ?>
    </span>
    <?php if ($post->Rubric !== ''): ?><span class="post-rubric"><?= Html::encode($post->Rubric) ?></span><?php endif; ?>
    <span class="post-card__title"><?= Html::encode($post->Title) ?></span>
    <span class="post-card__text"><?= Html::encode($post->Excerpt) ?></span>
    <span class="post-meta"><span><?= implode('</span><span>', array_map([Html::class, 'encode'], $post->getMeta())) ?></span></span>
    <?= Ui::arrow() ?>
</a>
