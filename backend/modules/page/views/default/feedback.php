<?php

/**
 * Feedback: the request form right in the first screen, then the short FAQ.
 *
 * @var yii\web\View $this
 * @var app\modules\page\models\Page $page
 * @var app\modules\page\models\Faq[] $faq
 */

use app\components\Content;

$hero = Content::block($page, 'Hero', [
    'Title' => "Расскажите,\nчто хотите создать",
    'Text' => "Оставьте контакты и кратко опишите проект. При наличии приложите план помещения или визуализации.",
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
    'crumbs' => [['Обратная связь']],
    'aside' => $this->render('@app/views/sections/lead-island', ['form' => ['formType' => 'Feedback']]),
]) ?>
<?= $this->render('@app/views/sections/faq', ['block' => $faqBlock, 'items' => $faq]) ?>
