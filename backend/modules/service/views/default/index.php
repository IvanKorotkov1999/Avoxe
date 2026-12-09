<?php

/**
 * Services page.
 *
 * @var yii\web\View $this
 * @var app\modules\page\models\Page $page
 * @var app\modules\service\models\Service[] $services
 * @var app\modules\page\models\Faq[] $faq
 */

use app\components\Content;
use app\helpers\Ui;
use yii\helpers\Html;

$hero = Content::block($page, 'Hero', [
    'Title' => "Услуги для вашего\nпространства",
    'Text' => "От проектирования и производства мебели\nдо готового кинозала “под ключ”",
    'LinkText' => 'Отправить проект на предрасчёт',
    'LinkUrl' => '#lead',
]);
$list = Content::block($page, 'List', [
    'Label' => 'Навигация по услугам',
    'Title' => 'Выберите услугу',
]);
$steps = Content::block($page, 'Steps', [
    'Label' => 'С чего начать?',
    'Title' => "Простые и понятные\nэтапы",
    'Items' => [
        ['Title' => 'Бесплатная консультация', 'Text' => 'Получите ответы на все интересующие вопросы'],
        ['Title' => 'Предварительная оценка', 'Text' => 'Сделаем расчет стоимости и предложим варианты'],
        ['Title' => 'Выбор материалов и согласование', 'Text' => 'Зафиксируем все детали и условия в договоре'],
        ['Title' => 'Монтаж и реализация', 'Text' => 'Сдача проекта и постгарантийная поддержка'],
    ],
]);
$banner = Content::block($page, 'Banner', [
    'Title' => "От концепции\nдо готового кинозала",
    'LinkText' => 'Отправить заявку',
    'LinkUrl' => '#lead',
]);
$leadBlock = Content::block($page, 'Lead', [
    'Label' => 'AVOXE CINEMA / Обращение',
    'Title' => "Расскажите о\nбудущем кинозале",
    'Text' => 'Опишите свою идею или задачу, а мы предложим лучшие решения! При наличии, отправьте план или визуализацию, фотографию или техническое задание.',
]);
$faqBlock = Content::block($page, 'Faq', [
    'Label' => 'FAQ',
    'Title' => 'Часто задаваемые вопросы',
    'Text' => 'Ответы на вопросы о проектировании, комплектации, реализации и мебели для домашнего кинозала.',
]);

// Short chip labels and the crop of each cover as in the mockup: [object-position, zoom].
$chips = [
    'ServiceTurnkey' => 'Кинотеатры под ключ',
    'ServiceDesign' => 'Проектирование',
    'ServiceAv' => 'AV-оборудование',
    'ServiceSoundproofing' => 'Звукоизоляция',
    'ServiceFinishing' => 'Декоративная отделка',
    'ServiceJoinery' => 'Столярные изделия / корпусная мебель',
    'ServiceRecliners' => 'Кресла-реклайнеры',
    'ServiceSmartHome' => 'Умный дом',
];
$crops = [
    'ServiceTurnkey' => ['38% 67%', 1.01],
    'ServiceDesign' => ['85% 59%', 1.02],
    'ServiceAv' => ['50% 50%', 1.02],
    'ServiceSoundproofing' => ['75% 77%', 1.14],
    'ServiceFinishing' => ['0% 90%', 1.01],
    'ServiceJoinery' => ['49% 64%', 1.08],
    'ServiceRecliners' => ['50% 44%', 1],
    'ServiceSmartHome' => ['50% 66%', 1.05],
];
?>

<?= $this->render('@app/views/sections/page-hero', [
    'block' => $hero,
    'title' => $page->H1 ?: $hero->Title,
    'image' => 'services-hero.webp',
    'position' => '0% 38%',
    'zoom' => 1.056,
    'shade' => [68, 0.06],
    'crumbs' => [['Услуги AVOXE CINEMA']],
]) ?>

<section class="section services">
    <div class="heading" data-reveal>
        <p class="eyebrow"><?= Html::encode($list->Label) ?></p>
        <h2 class="h2"><?= Ui::lines($list->Title) ?></h2>
    </div>
    <nav class="chips" aria-label="Услуги" data-reveal>
        <a class="chip is-active" href="/services" aria-current="page">Все услуги</a>
        <?php foreach ($services as $service): ?>
            <a class="chip" href="/<?= Html::encode($service->page->Slug) ?>"><?= Html::encode($chips[$service->page->Code] ?? $service->Name) ?></a>
        <?php endforeach; ?>
    </nav>
    <div class="services__grid">
        <?php foreach ($services as $index => $service): ?>
            <?php
            $cover = $service->cover ?? $service->image;
            [$position, $zoom] = $crops[$service->page->Code] ?? ['50% 50%', 1];
            ?>
            <a class="frame project-card project-card--service" href="/<?= Html::encode($service->page->Slug) ?>" data-reveal style="--reveal-order: <?= $index % 2 ?>">
                <?php if ($cover): ?>
                    <img src="<?= Html::encode($cover->getUrl()) ?>" alt="<?= Html::encode($cover->Alt ?: $service->Name) ?>" loading="lazy" style="object-position: <?= $position ?>; transform-origin: <?= $position ?>; --zoom: <?= $zoom ?>">
                <?php endif; ?>
                <div class="project-card__body">
                    <span class="num project-card__num"><?= Ui::num($index + 1) ?></span>
                    <h3 class="project-card__title"><?= Html::encode($service->Name) ?></h3>
                    <p class="project-card__text"><?= Html::encode($service->CardText ?: $service->ShortDescription) ?></p>
                    <div class="project-card__arrow"><?= Ui::arrow() ?></div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</section>

<section class="section steps">
    <div class="heading" data-reveal>
        <p class="eyebrow"><?= Html::encode($steps->Label) ?></p>
        <h2 class="h2"><?= Ui::lines($steps->Title) ?></h2>
    </div>
    <ol class="steps__grid" data-reveal>
        <?php foreach ($steps->Items as $index => $item): ?>
            <li class="steps__item">
                <span class="num"><?= Ui::num($index + 1) ?></span>
                <div>
                    <h3 class="feature__title"><?= Html::encode($item['Title']) ?></h3>
                    <p class="feature__text"><?= Html::encode($item['Text']) ?></p>
                </div>
            </li>
        <?php endforeach; ?>
    </ol>
</section>

<section class="banner banner--services">
    <img class="banner__bg" src="<?= Ui::staticUrl('services-banner.webp') ?>" alt="" width="1452" height="1083" loading="lazy">
    <div class="banner__content" data-reveal>
        <h2 class="h2"><?= Ui::lines($banner->Title) ?></h2>
        <?= Ui::button($banner->LinkText, $banner->LinkUrl, ['class' => 'btn--hero banner__cta']) ?>
    </div>
</section>

<?= $this->render('@app/views/sections/lead', ['block' => $leadBlock, 'form' => ['formType' => 'Estimate']]) ?>
<?= $this->render('@app/views/sections/faq', ['block' => $faqBlock, 'items' => $faq]) ?>
