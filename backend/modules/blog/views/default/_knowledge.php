<?php

/**
 * "Navigation by knowledge": three articles and a link to all of them.
 *
 * @var yii\web\View $this
 * @var object $block
 * @var app\modules\blog\models\Post[] $posts
 * @var string[]|null $topics   pass to show the topic filter and the search field
 */

use app\helpers\Ui;
use yii\helpers\Html;

if (!$posts) {
    return;
}
?>
<section class="section section--alt knowledge<?= isset($topics) ? ' knowledge--filter' : '' ?>">
    <div class="heading" data-reveal>
        <p class="eyebrow"><?= Html::encode($block->Label) ?></p>
        <h2 class="h2"><?= Ui::lines($block->Title) ?></h2>
    </div>
    <?php if (isset($topics)): ?>
        <?= $this->render('_filter', ['topics' => $topics, 'topic' => '', 'q' => '', 'placeholder' => 'Напишите ключевое слово, например: Акустика']) ?>
    <?php endif; ?>
    <div class="knowledge__grid">
        <?php foreach ($posts as $index => $post): ?>
            <?= $this->render('_card', ['post' => $post, 'index' => $index]) ?>
        <?php endforeach; ?>
    </div>
    <div class="knowledge__more"><?= Ui::linkArrow($block->LinkText, $block->LinkUrl) ?></div>
</section>
