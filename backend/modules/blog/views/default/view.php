<?php

/**
 * A single article or blog post.
 *
 * @var yii\web\View $this
 * @var app\modules\blog\models\Post $post
 * @var app\modules\blog\models\Post[] $related
 * @var string[] $topics
 * @var app\modules\page\models\Faq[] $faq
 */

use app\components\Content;
use app\helpers\Ui;
use app\modules\blog\models\Post;
use yii\helpers\Html;
use yii\helpers\Json;

$isArticle = $post->Type === Post::TYPE_ARTICLE;
$photos = $post->getPhotos();
$gallery = Json::encode(array_column($photos, 0));
$thumbs = array_slice($photos, 1, 2, true);

$knowledge = Content::block(null, 'Articles', [
    'Label' => 'Поиск темы',
    'Title' => 'Навигация по знаниям',
    'LinkText' => 'Все статьи',
    'LinkUrl' => '/articles',
]);
$lead = Content::block(null, 'Lead', [
    'Label' => 'AVOXE CINEMA / Обращение',
    'Title' => "Расскажите о\nбудущем кинозале",
    'Text' => 'Опишите свою идею или задачу, а мы предложим лучшие решения! При наличии, отправьте план или визуализацию, фотографию или техническое задание.',
]);
$faqBlock = Content::block(null, 'Faq', [
    'Label' => 'FAQ',
    'Title' => 'Часто задаваемые вопросы',
    'Text' => 'Ответы на вопросы о проектировании, комплектации, реализации и мебели для домашнего кинозала.',
]);

$schema = [
    '@context' => 'https://schema.org',
    '@type' => $isArticle ? 'Article' : 'NewsArticle',
    'headline' => $post->Title,
    'datePublished' => date('c', strtotime((string) ($post->PublishedAt ?: $post->CreatedAt))),
    'dateModified' => date('c', strtotime((string) ($post->UpdatedAt ?: $post->PublishedAt))),
    'image' => array_map(static fn ($photo) => Yii::$app->request->hostInfo . $photo[0], $photos),
    'publisher' => ['@type' => 'Organization', 'name' => Yii::$app->settings->get('SiteName', 'AVOXE CINEMA')],
];
?>
<article class="section post">
    <?= $this->render('@app/views/partials/crumbs', ['crumbs' => [
        $isArticle ? ['Статьи', '/articles'] : ['Блог', '/blog'],
        [$post->Title, null],
    ]]) ?>
    <div class="post__layout">
        <div class="post__side">
            <?php if ($post->Rubric !== ''): ?><p class="eyebrow"><?= Html::encode($post->Rubric) ?></p><?php endif; ?>
            <h1 class="h2 h2--72 post__title"><?= Html::encode($post->H1 ?: $post->Title) ?></h1>
            <p class="post-meta"><span><?= implode('</span><span>', array_map([Html::class, 'encode'], $post->getMeta())) ?></span></p>

            <?php if ($photos): ?>
                <button class="frame post__cover" type="button" data-gallery="<?= Html::encode($gallery) ?>" data-gallery-index="0" aria-label="Открыть фото">
                    <img src="<?= Html::encode($photos[0][0]) ?>" alt="<?= Html::encode($photos[0][1]) ?>" fetchpriority="high">
                </button>
                <?php if ($thumbs): ?>
                    <div class="post__thumbs">
                        <?php foreach ($thumbs as $index => [$url, $alt]): ?>
                            <button class="frame post__thumb" type="button" data-gallery="<?= Html::encode($gallery) ?>" data-gallery-index="<?= $index ?>" aria-label="Открыть фото">
                                <img src="<?= Html::encode($url) ?>" alt="<?= Html::encode($alt) ?>" loading="lazy">
                            </button>
                        <?php endforeach; ?>
                    </div>
                    <div class="post__more">
                        <button class="link-arrow post__gallery" type="button" data-gallery="<?= Html::encode($gallery) ?>" aria-label="Галерея">
                            <span>Галерея</span>
                            <?= Ui::icon('search-eye') ?>
                        </button>
                    </div>
                <?php endif; ?>
            <?php endif; ?>
        </div>

        <div class="post__body">
            <?php if (trim((string) $post->Excerpt) !== ''): ?>
                <p class="post__lead"><?= Ui::lines($post->Excerpt) ?></p>
            <?php endif; ?>
            <div class="post__content"><?= Ui::prose($post->Content) ?></div>
        </div>
    </div>
    <script type="application/ld+json"><?= Json::htmlEncode($schema) ?></script>
</article>

<?= $this->render('_knowledge', ['block' => $knowledge, 'posts' => $related, 'topics' => $topics]) ?>
<?= $this->render('@app/views/sections/lead', ['block' => $lead, 'form' => ['formType' => 'Estimate']]) ?>
<?= $this->render('@app/views/sections/faq', ['block' => $faqBlock, 'items' => $faq]) ?>
