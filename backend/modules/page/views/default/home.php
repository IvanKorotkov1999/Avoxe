<?php

/**
 * Home page.
 *
 * @var yii\web\View $this
 * @var app\modules\page\models\Page $page
 * @var app\modules\project\models\Project[] $projects
 * @var app\modules\service\models\Service[] $services
 * @var app\modules\page\models\Review[] $reviews
 * @var app\modules\page\models\Faq[] $faq
 */

use app\components\Content;
use app\helpers\Ui;
use yii\helpers\Html;

$hero = Content::block($page, 'Hero', [
    'Label' => 'AVOXE CINEMA · домашние кинотеатры, мебель и AV-интеграция',
    'Title' => "Кинотеатр,\nсозданный для вас",
    'Text' => 'Полный цикл создания домашнего кинотеатра: акустика, AV-оборудование, дизайн, мебель и финальная настройка звука и изображения.',
    'LinkText' => 'Начать проект',
    'LinkUrl' => '#lead',
]);
$about = Content::block($page, 'About', [
    'Label' => 'От чертежа до готового кинотеатра',
    'Title' => "Всё в одних руках.\nКаждая деталь\nна своём месте",
    'Text' => "Проектируем домашние кинотеатры и реализуем их под ключ: акустика, AV-оборудование, отделка, мебель, монтаж и финальная настройка.\n\nОдна команда согласует технические решения с архитектурой помещения. Экран, посадка, оборудование, кабельные трассы и мебель рассматриваются как части одного проекта.",
    'Items' => [
        ['Title' => 'Проектирование', 'Text' => 'От планировки до рабочей документации'],
        ['Title' => 'Собственное производство', 'Text' => 'Мебель и элементы интерьера под проект'],
        ['Title' => 'Интеграция и настройка', 'Text' => 'Монтаж компонентов и финальная калибровка'],
    ],
]);
$projectsBlock = Content::block($page, 'Projects', [
    'Label' => 'Проекты AVOXE CINEMA',
    'Title' => "Реализованные\nдомашние кинотеатры",
    'LinkText' => 'Все проекты',
    'LinkUrl' => '/projects',
]);
$servicesBlock = Content::block($page, 'Services', [
    'Label' => 'Услуги',
    'Title' => "От проектирования\nдо полной настройки",
    'Text' => 'Можно заказать отдельное направление или комплексную реализацию. Состав работ определяется задачей, помещением и стадией проекта.',
    'LinkText' => 'Все услуги',
    'LinkUrl' => '/services',
]);
$cycle = Content::block($page, 'Cycle', [
    'Label' => 'Полный цикл',
    'Title' => "Домашний кинотеатр\nпод ключ",
    'Text' => 'Восемь этапов связаны в один процесс. Конкретный состав и сроки работ определяются после оценки объекта.',
    'LinkText' => 'Домашний кинотеатр под ключ',
    'LinkUrl' => '/services/home-cinema-turnkey',
    'Items' => [
        ['Title' => 'Замеры и проектирование', 'Text' => 'Изучаем помещение, пожелания и ограничения.'],
        ['Title' => 'Акустика и звукоизоляция', 'Text' => 'Учитываем геометрию комнаты и пути передачи звука.'],
        ['Title' => 'Подбор AV-оборудования', 'Text' => 'Согласуем состав системы и размещение компонентов.'],
        ['Title' => 'Дизайн и отделка', 'Text' => 'Увязываем технические требования с интерьером.'],
        ['Title' => 'Мебель и элементы интерьера', 'Text' => 'На собственном производстве разрабатываем изделия под проект.'],
        ['Title' => 'Монтаж и интеграция', 'Text' => 'Устанавливаем компоненты и соединяем системы.'],
        ['Title' => 'Настройка и калибровка', 'Text' => 'Настраиваем звук, изображение и управление.'],
        ['Title' => 'Сдача объекта', 'Text' => 'Проверяем работу согласованной системы.'],
    ],
]);
$production = Content::block($page, 'Production', [
    'Label' => 'Собственное производство',
    'Title' => "Мебель и элементы\nинтерьера под проект",
    'Text' => 'Собственное мебельное производство помогает учитывать габариты помещения, расположение оборудования и требования к общей композиции. Конкретные изделия и конструкция согласуются по задаче.',
    'LinkText' => 'Производство AVOXE CINEMA',
    'LinkUrl' => '/production',
    'Items' => [
        ['Title' => 'Кресла-реклайнеры', 'Text' => 'Посадка и габариты проверяются с учётом планировки и обзора экрана.', 'Url' => '/catalog'],
        ['Title' => 'Порталы и ниши', 'Text' => 'Экранная зона и оборудование в согласованном интерьерном решении.', 'Url' => '/services/joinery'],
        ['Title' => 'Акустические панели', 'Text' => 'Элементы, связанные с акустической задачей и отделкой помещения.', 'Url' => '/services/decorative-finishing'],
        ['Title' => 'Мягкая и корпусная мебель', 'Text' => 'Изделия и детали по размерам и задачам конкретного проекта.', 'Url' => '/custom-furniture'],
    ],
]);
$partners = Content::block($page, 'Partners', [
    'Label' => 'Архитекторам и дизайнерам',
    'Title' => "Техническая\nинтеграция без потери\nархитектурной идеи",
    'Text' => 'Мы полноценно участвуем в реализации архитектурных и дизайнерских проектов, а также самостоятельно разрабатываем их с нуля.',
    'LinkText' => 'Сотрудничество',
    'LinkUrl' => '/partners',
    'Items' => [
        ['Title' => 'Исходные данные', 'Text' => 'Изучаем планы, визуализации и возможности помещения.'],
        ['Title' => 'Техническая проработка', 'Text' => 'Согласуем оборудование, акустику, мебель и точки подключения.'],
        ['Title' => 'Собственное производство', 'Text' => 'Изготавливаем мебель и декоративные элементы.'],
        ['Title' => 'Координация', 'Text' => 'Фиксируем связанные задачи и точки взаимодействия участников.'],
    ],
]);
$banner = Content::block($page, 'Banner', [
    'Title' => "От документации\nдо готового изделия",
    'LinkText' => 'Каталог кресел-реклайнеров',
    'LinkUrl' => '/catalog',
]);
$reviewsBlock = Content::block($page, 'Reviews', [
    'Label' => 'Отзывы',
    'Title' => 'За каждым отзывом стоит успешный опыт совместной работы',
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

$paragraphs = static fn (string $text): array => array_filter(array_map('trim', preg_split('/\n\s*\n/', $text)));
?>

<section class="hero">
    <img class="hero__bg" src="<?= Ui::staticUrl('hero-2.webp') ?>" alt="" width="1681" height="936" fetchpriority="high">
    <div class="hero__content">
        <p class="hero__eyebrow"><?= Html::encode($hero->Label) ?></p>
        <h1 class="h1 hero__title"><?= Ui::lines($page->H1 ?: $hero->Title) ?></h1>
        <p class="hero__text"><?= Html::encode($hero->Text) ?></p>
        <?= Ui::button($hero->LinkText, $hero->LinkUrl, ['class' => 'btn--hero btn--underline hero__cta']) ?>
    </div>
</section>

<section class="section about">
    <div class="split">
        <div class="heading" data-reveal>
            <p class="eyebrow"><?= Html::encode($about->Label) ?></p>
            <h2 class="h2 about__title"><?= Ui::lines($about->Title) ?></h2>
        </div>
        <div class="about__body" data-reveal>
            <?php foreach ($paragraphs($about->Text) as $paragraph): ?>
                <p class="text text--lead"><?= Html::encode($paragraph) ?></p>
            <?php endforeach; ?>
            <ul class="about__points">
                <?php foreach ($about->Items as $index => $item): ?>
                    <li class="about__point">
                        <span class="num"><?= Ui::num($index + 1) ?></span>
                        <h3 class="feature__title"><?= Html::encode($item['Title']) ?></h3>
                        <p class="feature__text"><?= Html::encode($item['Text']) ?></p>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>

<?php if ($projects): ?>
<section class="section section--alt home-projects">
    <div class="heading" data-reveal>
        <p class="eyebrow"><?= Html::encode($projectsBlock->Label) ?></p>
        <h2 class="h2"><?= Ui::lines($projectsBlock->Title) ?></h2>
    </div>
    <div class="home-projects__grid">
        <?php foreach ($projects as $index => $project): ?>
            <a class="frame project-card" href="/projects/<?= Html::encode($project->Slug) ?>" data-reveal style="--reveal-order: <?= $index ?>">
                <?php if ($project->cover): ?>
                    <img src="<?= Html::encode($project->cover->getUrl()) ?>" alt="<?= Html::encode($project->cover->Alt ?: $project->Name) ?>" loading="lazy">
                <?php endif; ?>
                <div class="project-card__body">
                    <span class="num project-card__num"><?= Ui::num($index + 1) ?></span>
                    <h3 class="project-card__title"><?= Html::encode($project->Name) ?></h3>
                    <p class="project-card__text"><?= Html::encode($project->ShortDescription) ?></p>
                    <div class="project-card__arrow"><?= Ui::arrow() ?></div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
    <div class="section__more"><?= Ui::linkArrow($projectsBlock->LinkText, $projectsBlock->LinkUrl) ?></div>
</section>
<?php endif; ?>

<?php if ($services): ?>
<section class="section home-services">
    <div class="split">
        <div class="heading" data-reveal>
            <p class="eyebrow"><?= Html::encode($servicesBlock->Label) ?></p>
            <h2 class="h2"><?= Ui::lines($servicesBlock->Title) ?></h2>
            <p class="text home-services__text"><?= Html::encode($servicesBlock->Text) ?></p>
            <img class="home-services__devices" src="<?= Ui::staticUrl('services-devices.webp') ?>" alt="" width="1024" height="524" loading="lazy">
        </div>
        <div data-reveal>
            <ul class="service-list">
                <?php foreach ($services as $index => $service): ?>
                    <li>
                        <a class="service-row" href="/<?= Html::encode($service->page->Slug) ?>">
                            <span class="num"><?= Ui::num($index + 1) ?></span>
                            <span class="frame service-row__thumb">
                                <?php if ($service->image): ?>
                                    <img src="<?= Html::encode($service->image->getUrl()) ?>" alt="" loading="lazy">
                                <?php endif; ?>
                            </span>
                            <span class="service-row__body">
                                <span class="service-row__title"><?= Html::encode($service->Name) ?></span>
                                <span class="service-row__text" style="display:block"><?= Html::encode($service->ShortDescription) ?></span>
                            </span>
                            <span class="service-row__arrow"><?= Ui::arrow() ?></span>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="section__more"><?= Ui::linkArrow($servicesBlock->LinkText, $servicesBlock->LinkUrl, ['class' => 'link-arrow--bold']) ?></div>
        </div>
    </div>
</section>
<?php endif; ?>

<section class="section section--alt cycle">
    <div class="cycle__head" data-reveal>
        <div class="heading">
            <p class="eyebrow"><?= Html::encode($cycle->Label) ?></p>
            <h2 class="h2"><?= Ui::lines($cycle->Title) ?></h2>
        </div>
        <p class="cycle__note"><?= Html::encode($cycle->Text) ?></p>
    </div>
    <ol class="cycle__grid">
        <?php foreach ($cycle->Items as $index => $item): ?>
            <li class="cycle__stage" data-reveal style="--reveal-order: <?= $index % 4 ?>">
                <span class="cycle__label">Этап <?= Ui::num($index + 1) ?></span>
                <h3 class="feature__title"><?= Html::encode($item['Title']) ?></h3>
                <p class="feature__text"><?= Html::encode($item['Text']) ?></p>
            </li>
        <?php endforeach; ?>
    </ol>
    <div class="section__more"><?= Ui::linkArrow($cycle->LinkText, $cycle->LinkUrl) ?></div>
</section>

<section class="section production">
    <img class="production__image" src="<?= Ui::staticUrl('production-recliner.webp') ?>" alt="Кресла-реклайнеры AVOXE CINEMA" width="1536" height="1024" loading="lazy" data-reveal>
    <div class="production__body" data-reveal>
        <p class="eyebrow"><?= Html::encode($production->Label) ?></p>
        <h2 class="h2 h2--68"><?= Ui::lines($production->Title) ?></h2>
        <p class="text production__text"><?= Html::encode($production->Text) ?></p>
        <ul class="production__list">
            <?php foreach ($production->Items as $index => $item): ?>
                <li>
                    <a class="production__row" href="<?= Html::encode($item['Url'] ?? $production->LinkUrl) ?>">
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
        <div class="section__more"><?= Ui::linkArrow($production->LinkText, $production->LinkUrl) ?></div>
    </div>
</section>

<section class="section section--alt partners-teaser">
    <div class="heading" data-reveal>
        <p class="eyebrow"><?= Html::encode($partners->Label) ?></p>
        <h2 class="h2 h2--62"><?= Ui::lines($partners->Title) ?></h2>
        <p class="text partners-teaser__text"><?= Html::encode($partners->Text) ?></p>
    </div>
    <div data-reveal>
        <ul class="partners-teaser__grid">
            <?php foreach ($partners->Items as $index => $item): ?>
                <li class="partners-teaser__item">
                    <span class="num"><?= Ui::num($index + 1) ?></span>
                    <h3 class="feature__title"><?= Html::encode($item['Title']) ?></h3>
                    <p class="feature__text"><?= Html::encode($item['Text']) ?></p>
                </li>
            <?php endforeach; ?>
        </ul>
        <div class="section__more"><?= Ui::linkArrow($partners->LinkText, $partners->LinkUrl) ?></div>
    </div>
</section>

<section class="banner">
    <img class="banner__bg" src="<?= Ui::staticUrl('banner-catalog.webp') ?>" alt="" width="1452" height="1083" loading="lazy">
    <div class="banner__content" data-reveal>
        <h2 class="h2"><?= Ui::lines($banner->Title) ?></h2>
        <?= Ui::linkArrow($banner->LinkText, $banner->LinkUrl) ?>
    </div>
</section>

<?= $this->render('@app/views/sections/reviews', ['block' => $reviewsBlock, 'items' => $reviews]) ?>
<?= $this->render('@app/views/sections/lead', ['block' => $leadBlock, 'form' => ['formType' => 'Estimate']]) ?>
<?= $this->render('@app/views/sections/faq', ['block' => $faqBlock, 'items' => $faq]) ?>
