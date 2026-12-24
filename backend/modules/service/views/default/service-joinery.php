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
    'Text' => "Проектируются и изготавливаются по индивидуальным размерам на\nзаказ, учитывая материалы и архитектуру объекта.",
    'LinkText' => 'Заказать',
    'LinkUrl' => '#lead',
]);
$makes = Content::block($page, 'Makes', [
    'Label' => 'Собственное производство',
    'Title' => 'Что создаём?',
    'Items' => [
        ['Title' => 'Корпусная мебель', 'Text' => 'Изготавливаем изделия от тумб и шкафов до встроенных систем хранения любой сложности.', 'Photos' => "joinery-1.webp\njoinery-2.webp"],
        ['Title' => 'Акустические двери', 'Text' => 'Производим многослойные акустические двери с индексом звукоизоляции Rw 40-45 дБ.', 'Photos' => "joinery-3.webp\njoinery-4.webp"],
        ['Title' => 'Порталы и ниши', 'Text' => 'Интегрируем их в архитектуру помещения, адаптируя размеры и материалы под интерьер.', 'Photos' => "joinery-5.webp\njoinery-6.webp"],
        ['Title' => "Декоративные и\nакустические панели", 'Text' => 'Создаем декоративные элементы, подбирая материалы, фактуры и отделку, учитывая акустические свойства.', 'Photos' => "joinery-7.webp\njoinery-8.webp"],
    ],
]);
$stages = Content::block($page, 'Stages', [
    'Label' => 'Этапы производства',
    'Title' => "От документации\nдо готового изделия",
    'Items' => [
        ['Title' => 'Проработка конструкции', 'Text' => 'Учитываются размеры, соединения и требования к монтажу.'],
        ['Title' => 'Подбор материалов', 'Text' => 'Предоставляем большой выбор материалов под любые задачи.'],
        ['Title' => 'Изготовление', 'Text' => 'Детали производятся по согласованной документации.'],
        ['Title' => 'Контроль качества', 'Text' => 'Изделие проверяется по всем техническим требованиям.'],
        ['Title' => 'Доставка и монтаж', 'Text' => 'Доставим ваше изделие и интегрируем в пространство.'],
    ],
]);
$related = Content::block($page, 'Related', [
    'Label' => 'Мебель и интерьерные элементы',
    'Title' => "Изделия проектируются\nпод конкретный объект",
    'Text' => 'Размеры, материалы и размещение согласуются с экранной зоной, оборудованием, проходами и общей композицией интерьера.',
    'Items' => [
        ['Title' => 'Проработка идеи', 'Text' => 'Продумываем дизайн, отталкиваясь от концепции.'],
        ['Title' => 'Готовим образцы', 'Text' => 'Предлагаем выкрасы'],
        ['Title' => 'Индивидуальный заказ', 'Text' => 'Изделия по референсу или заданию'],
    ],
]);
?>

<?= $this->render('@app/views/sections/page-hero', [
    'block' => $hero,
    'title' => $page->H1 ?: $hero->Title,
    'image' => 'hero-joinery.webp',
    'crumbs' => $crumbs,
]) ?>

<?= $this->render('@app/views/sections/photo-rows', ['block' => $makes]) ?>

<?= $this->render('@app/views/sections/stages', ['block' => $stages, 'alt' => true]) ?>
<?= $this->render('@app/views/sections/production', [
    'block' => $related,
    'image' => 'joinery-2.webp',
    'imageAlt' => 'Корпусная мебель AVOXE CINEMA',
    'titleClass' => 'h2--62',
    'cover' => true,
    'links' => false,
]) ?>
<?= $this->render('@app/views/sections/lead', ['block' => $leadBlock, 'form' => $form]) ?>
<?= $this->render('@app/views/sections/faq', ['block' => $faqBlock, 'items' => $faq]) ?>
