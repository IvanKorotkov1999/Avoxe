<?php

/**
 * Blog: news and events of the company.
 *
 * @var yii\web\View $this
 * @var app\modules\page\models\Page $page
 * @var app\modules\blog\models\Post|null $featured   the latest news
 * @var app\modules\blog\models\Post[] $news          the news before it
 * @var app\modules\blog\models\Post[] $articles
 * @var app\modules\page\models\Faq[] $faq
 */

use app\components\Content;
use app\helpers\Ui;
use yii\helpers\Html;

$hero = Content::block($page, 'Hero', [
    'Title' => "Блог\nAVOXE CINEMA",
    'Text' => 'Новости, события, новинки и проекты: самое важное из жизни компании.',
]);
$list = Content::block($page, 'List', [
    'Label' => 'Блог',
    'Title' => "Экспертные материалы\nо домашнем кинотеатре",
    'Text' => 'Новая статья',
]);
$knowledge = Content::block($page, 'Articles', [
    'Label' => 'Статьи',
    'Title' => 'Навигация по знаниям',
    'LinkText' => 'Все статьи',
    'LinkUrl' => '/articles',
]);
$lead = Content::block($page, 'Lead', [
    'Label' => 'AVOXE CINEMA / Обращение',
    'Title' => "Расскажите о\nбудущем кинозале",
    'Text' => 'Свяжитесь с нами по номеру телефона ' . Yii::$app->settings->get('Phone') . ' или оставьте ваши контактные данные в форме справа и мы свяжемся с вами в удобное время.',
]);
$faqBlock = Content::block($page, 'Faq', [
    'Label' => 'FAQ',
    'Title' => 'Часто задаваемые вопросы',
    'Text' => 'Ответы на вопросы о проектировании, комплектации, реализации и мебели для домашнего кинозала.',
]);
$photos = $featured ? $featured->getPhotos() : [];
?>

<?= $this->render('@app/views/sections/page-hero', [
    'block' => $hero,
    'title' => $page->H1 ?: $hero->Title,
    'image' => 'hero-1.webp',
    'crumbs' => [['Блог']],
]) ?>

<section class="section blog">
    <div class="heading" data-reveal>
        <p class="eyebrow"><?= Html::encode($list->Label) ?></p>
        <h2 class="h2"><?= Ui::lines($list->Title) ?></h2>
    </div>

    <?php if ($featured): ?>
        <div class="blog__layout">
            <article class="blog__featured" data-reveal>
                <div class="frame blog__slider" data-photo-slider>
                    <div class="photo-track" data-photo-track>
                        <?php foreach ($photos as [$url, $alt]): ?>
                            <a href="<?= Html::encode($featured->getUrl()) ?>" tabindex="-1"><img src="<?= Html::encode($url) ?>" alt="<?= Html::encode($alt) ?>" loading="lazy"></a>
                        <?php endforeach; ?>
                    </div>
                    <?php if (count($photos) > 1): ?>
                        <?php foreach (['prev' => 'Предыдущее фото', 'next' => 'Следующее фото'] as $dir => $label): ?>
                            <button class="photo-arrow photo-arrow--<?= $dir ?>" type="button" data-photo-<?= $dir ?> aria-label="<?= $label ?>">
                                <svg viewBox="0 0 28 28" fill="none" aria-hidden="true"><path d="M28 2.634 6.258 13.928v.144L28 25.366 26.641 28 0 14.072v-.144L26.641 0 28 2.634Z" fill="currentColor"/></svg>
                            </button>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
                <p class="post-rubric post-rubric--lg"><?= Html::encode($list->Text) ?></p>
                <h3 class="blog__title"><a href="<?= Html::encode($featured->getUrl()) ?>"><?= Html::encode($featured->Title) ?></a></h3>
                <div class="blog__text"><?= Ui::prose($featured->Excerpt) ?></div>
                <p class="post-meta"><span><?= implode('</span><span>', array_map([Html::class, 'encode'], $featured->getMeta())) ?></span></p>
            </article>

            <?php if ($news): ?>
                <div class="blog__list" tabindex="0" aria-label="Другие материалы блога">
                    <?php foreach ($news as $index => $post): ?>
                        <article class="post-row" data-reveal style="--reveal-order: <?= min($index, 4) ?>">
                            <a class="frame post-row__media" href="<?= Html::encode($post->getUrl()) ?>" tabindex="-1" aria-hidden="true">
                                <?php if ($post->cover): ?>
                                    <img src="<?= Html::encode($post->cover->getUrl()) ?>" alt="" loading="lazy">
                                <?php endif; ?>
                            </a>
                            <div class="post-row__body">
                                <?php if ($post->Rubric !== ''): ?><p class="post-rubric"><?= Html::encode($post->Rubric) ?></p><?php endif; ?>
                                <h3 class="post-row__title"><a href="<?= Html::encode($post->getUrl()) ?>"><?= Html::encode($post->Title) ?></a></h3>
                                <p class="post-row__text"><?= Html::encode($post->Excerpt) ?></p>
                                <p class="post-meta"><span><?= implode('</span><span>', array_map([Html::class, 'encode'], $post->getMeta())) ?></span></p>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <p class="blog__empty">Первые материалы скоро появятся.</p>
    <?php endif; ?>
</section>

<?= $this->render('_knowledge', ['block' => $knowledge, 'posts' => $articles]) ?>
<?= $this->render('@app/views/sections/lead', ['block' => $lead, 'form' => ['formType' => 'Callback']]) ?>
<?= $this->render('@app/views/sections/faq', ['block' => $faqBlock, 'items' => $faq]) ?>
