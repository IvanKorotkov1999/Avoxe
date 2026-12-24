<?php

/**
 * Questions and answers: every visible question, then the request form.
 *
 * @var yii\web\View $this
 * @var app\modules\page\models\Page $page
 * @var app\modules\page\models\Faq[] $faq
 */

use app\components\Content;

$hero = Content::block($page, 'Hero', [
    'Title' => "Важные вопросы\nи понятные ответы",
    'Text' => "Ответы на вопросы о проектировании, комплектации, реализации\nи мебели для домашнего кинозала.",
    'LinkText' => 'Заказать проект',
    'LinkUrl' => '#lead',
]);
$faqBlock = Content::block($page, 'Faq', [
    'Label' => 'FAQ',
    'Title' => 'Часто задаваемые вопросы',
    'Text' => 'Ответы на вопросы о проектировании, комплектации, реализации и мебели для домашнего кинозала.',
]);
$lead = Content::block($page, 'Lead', [
    'Label' => 'AVOXE CINEMA / Обращение',
    'Title' => "Расскажите о\nбудущем кинозале",
    'Text' => 'Опишите свою идею или задачу, а мы предложим лучшие решения! При наличии, отправьте план или визуализацию, фотографию или техническое задание.',
]);
?>

<?= $this->render('@app/views/sections/page-hero', [
    'block' => $hero,
    'title' => $page->H1 ?: $hero->Title,
    'image' => null,
    'art' => 'faq-question.webp',
    'crumbs' => [['FAQ']],
]) ?>
<?= $this->render('@app/views/sections/faq', ['block' => $faqBlock, 'items' => $faq]) ?>
<?= $this->render('@app/views/sections/lead', ['block' => $lead, 'form' => ['formType' => 'Estimate']]) ?>
