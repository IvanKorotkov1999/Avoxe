<?php

/**
 * Library of articles with a topic filter and a search.
 *
 * @var yii\web\View $this
 * @var app\modules\page\models\Page $page
 * @var app\modules\blog\models\Post[] $posts
 * @var app\modules\blog\models\Post|null $featured   the newest article
 * @var yii\data\Pagination $pagination
 * @var string[] $topics
 * @var string $topic
 * @var string $q
 * @var app\modules\page\models\Faq[] $faq
 */

use app\components\Content;
use app\helpers\Ui;
use yii\helpers\Html;

$head = Content::block($page, 'Hero', [
    'Label' => 'Библиотека AVOXE CINEMA',
    'Title' => 'Статьи по темам',
    'Text' => 'Напишите ключевое слово, например: Кинотеатр',
]);
$new = Content::block($page, 'New', [
    'Label' => 'Новая статья',
    'LinkText' => 'Читать статью',
]);
$lead = Content::block($page, 'Lead', [
    'Label' => 'AVOXE CINEMA / Обращение',
    'Title' => "Расскажите о\nбудущем кинозале",
    'Text' => 'Опишите свою идею или задачу, а мы предложим лучшие решения! При наличии, отправьте план или визуализацию, фотографию или техническое задание.',
]);
$faqBlock = Content::block($page, 'Faq', [
    'Label' => 'FAQ',
    'Title' => 'Часто задаваемые вопросы',
    'Text' => 'Ответы на вопросы о проектировании, комплектации, реализации и мебели для домашнего кинозала.',
]);
?>
<section class="section articles">
    <?= $this->render('@app/views/partials/crumbs', ['crumbs' => [['Статьи', null]]]) ?>
    <div class="heading">
        <p class="eyebrow"><?= Html::encode($head->Label) ?></p>
        <h1 class="h2 h2--72"><?= Ui::lines($page->H1 ?: $head->Title) ?></h1>
    </div>
    <?= $this->render('_filter', ['topics' => $topics, 'topic' => $topic, 'q' => $q, 'placeholder' => $head->Text]) ?>

    <?php if ($posts): ?>
        <div class="articles__grid">
            <?php foreach ($posts as $index => $post): ?>
                <article class="post-row post-row--wide" data-reveal style="--reveal-order: <?= $index % 2 ?>">
                    <a class="frame post-row__media" href="<?= Html::encode($post->getUrl()) ?>" tabindex="-1" aria-hidden="true">
                        <?php if ($post->cover): ?>
                            <img src="<?= Html::encode($post->cover->getUrl()) ?>" alt="" loading="lazy">
                        <?php endif; ?>
                    </a>
                    <div class="post-row__body">
                        <?php if ($post->Rubric !== ''): ?><p class="post-rubric"><?= Html::encode($post->Rubric) ?></p><?php endif; ?>
                        <h2 class="post-row__title"><a href="<?= Html::encode($post->getUrl()) ?>"><?= Html::encode($post->Title) ?></a></h2>
                        <p class="post-row__text"><?= Html::encode($post->Excerpt) ?></p>
                        <p class="post-meta"><span><?= implode('</span><span>', array_map([Html::class, 'encode'], $post->getMeta())) ?></span></p>
                        <?= Ui::linkArrow($new->LinkText, $post->getUrl(), ['class' => 'post-row__more', 'aria-label' => $new->LinkText . ': ' . $post->Title]) ?>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
        <?= $this->render('@app/views/partials/pager', ['pagination' => $pagination]) ?>
    <?php elseif ($topic !== '' || $q !== ''): ?>
        <p class="blog__empty">По вашему запросу ничего не нашлось. <a href="/articles">Показать все статьи</a></p>
    <?php else: ?>
        <p class="blog__empty">Первые статьи скоро появятся.</p>
    <?php endif; ?>
</section>

<?php if ($featured && $topic === '' && $q === ''): ?>
    <section class="section articles-new">
        <div class="articles-new__body" data-reveal>
            <p class="post-rubric post-rubric--lg"><?= Html::encode($new->Label) ?></p>
            <h2 class="blog__title"><a href="<?= Html::encode($featured->getUrl()) ?>"><?= Html::encode($featured->Title) ?></a></h2>
            <p class="articles-new__text"><?= Html::encode($featured->Excerpt) ?></p>
            <p class="post-meta"><span><?= implode('</span><span>', array_map([Html::class, 'encode'], $featured->getMeta())) ?></span></p>
            <?= Ui::linkArrow($new->LinkText, $featured->getUrl(), ['class' => 'articles-new__more']) ?>
        </div>
        <a class="frame articles-new__media" href="<?= Html::encode($featured->getUrl()) ?>" tabindex="-1" aria-hidden="true" data-reveal>
            <?php if ($featured->cover): ?>
                <img src="<?= Html::encode($featured->cover->getUrl()) ?>" alt="" loading="lazy">
            <?php endif; ?>
        </a>
    </section>
<?php endif; ?>

<?= $this->render('@app/views/sections/lead', ['block' => $lead, 'form' => ['formType' => 'Estimate']]) ?>
<?= $this->render('@app/views/sections/faq', ['block' => $faqBlock, 'items' => $faq]) ?>
