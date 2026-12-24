<?php

/**
 * Delivery: what is agreed before shipping and where we deliver.
 *
 * @var yii\web\View $this
 * @var app\modules\page\models\Page $page
 * @var app\modules\page\models\Faq[] $faq
 */

use app\components\Content;

$hero = Content::block($page, 'Hero', [
    'Title' => 'Доставка',
    'Text' => 'Организуем доставку AV-оборудования, мебели и изделий собственного производства по Москве, Московской области и в любые регионы России',
]);
$terms = Content::block($page, 'Terms', [
    'Label' => 'Что уточняется до отгрузки',
    'Title' => "Условия доставки зависят\nот конкретного объекта",
    'Text' => "Сроки, стоимость, способ перевозки, подъём и монтаж согласуются до оформления поставки.\nДля точного расчёта нужны адрес, состав заказа и сведения о доступе к месту установки.",
    'Items' => [
        ['Title' => 'Адрес и доступ', 'Text' => 'Точный адрес, этаж и ограничения по проезду или разгрузке.'],
        ['Title' => 'Упаковка и защита', 'Text' => 'Размеры изделия и упаковки, ширина проёмов и поворотов.'],
        ['Title' => 'Передача', 'Text' => 'Контакт принимающего лица и согласованное время.'],
        ['Title' => 'Монтаж', 'Text' => 'Осуществление монтажа по согласованию.'],
    ],
]);
$geo = Content::block($page, 'Geography', [
    'Label' => 'География',
    'Title' => "Москва, область\nи регионы России",
    'Text' => 'Стоимость и сроки доставки рассчитываются индивидуально с учётом характеристик груза и адреса получателя.',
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

<?= $this->render('@app/views/sections/page-hero', [
    'block' => $hero,
    'title' => $page->H1 ?: $hero->Title,
    'image' => null,
    'crumbs' => [['Доставка']],
]) ?>
<?= $this->render('@app/views/sections/facts', ['block' => $terms, 'columns' => 4, 'alt' => true]) ?>
<section class="section geo">
    <div class="heading geo__body" data-reveal>
        <p class="eyebrow"><?= \yii\helpers\Html::encode($geo->Label) ?></p>
        <h2 class="h2"><?= \app\helpers\Ui::lines($geo->Title) ?></h2>
        <p class="facts__text"><?= \app\helpers\Ui::lines($geo->Text) ?></p>
    </div>
</section>
<?= $this->render('@app/views/sections/lead', ['block' => $lead, 'form' => ['formType' => 'Callback']]) ?>
<?= $this->render('@app/views/sections/faq', ['block' => $faqBlock, 'items' => $faq]) ?>
