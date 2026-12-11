<?php

/**
 * Service: joinery and cabinet furniture.
 *
 * @var yii\web\View $this
 * @var app\modules\page\models\Page $page
 * @var app\modules\service\models\Service|null $service
 * @var app\modules\project\models\Project[] $projects
 * @var app\modules\page\models\Faq[] $faq
 */

use app\components\Content;
use app\helpers\Ui;
use yii\helpers\Html;

$crumb = 'Столярные изделия и корпусная мебель';
[$leadBlock, $faqBlock, $crumbs, $form] = require __DIR__ . '/_shared.php';
$lead = Content::block($page, 'Lead', [
    'Title' => "Обсудить проект",
    'Text' => 'Опишите свою идею или задачу, а мы предложим лучшие решения! При наличии, отправьте план или визуализацию, фотографию или техническое задание.',
]);
$leadBlock->Title = $lead->Title;
$leadBlock->Text = $lead->Text;

$hero = Content::block($page, 'Hero', [
    'Title' => "Столярные изделия\nи корпусная мебель",
    'Text' => "Изделия проектируются по индивидуальным размерам,\nучитывая материалы и архитектуру объекта.",
    'LinkText' => 'Заказать проект',
    'LinkUrl' => '#lead',
]);
$makes = Content::block($page, 'Makes', [
    'Label' => 'Собственное производство',
    'Title' => 'Что создаём',
    'Items' => [
        ['Title' => 'Корпусная мебель', 'Text' => 'Создаём корпусную мебель с учётом архитектуры пространства и уникальных задач: от тумб и шкафов до встроенных систем хранения.'],
        ['Title' => 'Акустические двери', 'Text' => 'Создаём акустические двери по индивидуальным размерам, обеспечивая высокий уровень звукоизоляции и эстетическую целостность интерьера.'],
        ['Title' => 'Порталы и ниши', 'Text' => 'Создаём порталы и ниши, интегрируя их в архитектуру помещения, адаптируя размеры, материалы и отделку под проект.'],
        ['Title' => 'Декоративные панели', 'Text' => 'Создаём панели, подбирая материалы, фактуры и отделку под индивидуальный проект.'],
    ],
]);
$stages = Content::block($page, 'Stages', [
    'Label' => 'Этапы производства',
    'Title' => "От документации\nдо готового изделия",
    'Items' => [
        ['Title' => 'Проработка конструкции', 'Text' => 'Уточняются размеры, соединения и требования к монтажу.'],
        ['Title' => 'Подбор материалов', 'Text' => 'Предоставляем большой выбор материалов под любые задачи.'],
        ['Title' => 'Изготовление', 'Text' => 'Детали производятся по согласованной документации.'],
        ['Title' => 'Контроль и подготовка', 'Text' => 'Изделие проверяется по всем техническим требованиям.'],
        ['Title' => 'Доставка', 'Text' => 'Доставим ваше изделие и интегрируем в пространство.'],
    ],
]);
$related = Content::block($page, 'Related', [
    'Label' => 'Мебель и интерьерные элементы',
    'Title' => "Изделия проектируются\nпод конкретный объект",
    'Text' => 'Размеры, материалы и размещение согласуются с экранной зоной, оборудованием, проходами и общей композицией интерьера.',
    'Items' => [
        ['Title' => 'Кресла-реклайнеры', 'Text' => 'Посмотреть доступные модели', 'Url' => '/services/recliners'],
        ['Title' => 'Производство', 'Text' => 'Материалы и изготовление', 'Url' => '/production'],
        ['Title' => 'Индивидуальный заказ', 'Text' => 'Изделия по референсу или заданию', 'Url' => '/custom-furniture'],
    ],
]);
// Two photos per row of "Что создаём", in the order of the rows.
$photos = [
    ['joinery-1.webp', 'joinery-2.webp'],
    ['joinery-3.webp', 'joinery-4.webp'],
    ['joinery-5.webp', 'joinery-6.webp'],
    ['joinery-7.webp', 'joinery-8.webp'],
];
?>

<?= $this->render('@app/views/sections/page-hero', [
    'block' => $hero,
    'title' => $page->H1 ?: $hero->Title,
    'image' => 'hero-joinery.webp',
    'crumbs' => $crumbs,
]) ?>

<section class="section makes">
    <div class="heading" data-reveal>
        <p class="eyebrow"><?= Html::encode($makes->Label) ?></p>
        <h2 class="h2"><?= Ui::lines($makes->Title) ?></h2>
    </div>
    <div class="makes__rows">
        <?php foreach ($makes->Items as $index => $item): ?>
            <article class="makes__row<?= $index % 2 ? ' makes__row--flip' : '' ?>" data-reveal>
                <div class="makes__info">
                    <div class="makes__copy">
                        <h3 class="makes__title"><?= Html::encode($item['Title']) ?></h3>
                        <p class="makes__text"><?= Html::encode($item['Text']) ?></p>
                    </div>
                    <svg class="makes__chevron" viewBox="0 0 14 24" fill="none" aria-hidden="true"><path d="M1 1l12 11L1 23" stroke="currentColor"/></svg>
                </div>
                <?php foreach ($photos[$index % count($photos)] as $photo): ?>
                    <img class="makes__photo" src="<?= Ui::staticUrl($photo) ?>" alt="<?= Html::encode($item['Title']) ?>" loading="lazy">
                <?php endforeach; ?>
            </article>
        <?php endforeach; ?>
    </div>
</section>

<?= $this->render('@app/views/sections/stages', ['block' => $stages, 'alt' => true]) ?>
<?= $this->render('@app/views/sections/production', [
    'block' => $related,
    'image' => 'joinery-related.webp',
    'imageAlt' => 'Консоль из массива для домашнего кинотеатра',
    'titleClass' => 'h2--62',
    'mod' => 'production--drop',
]) ?>
<?= $this->render('@app/views/sections/lead', ['block' => $leadBlock, 'form' => $form]) ?>
<?= $this->render('@app/views/sections/faq', ['block' => $faqBlock, 'items' => $faq]) ?>
