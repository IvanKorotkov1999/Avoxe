<?php

/**
 * Service created in the CMS: a general layout filled entirely from the editable blocks.
 *
 * @var yii\web\View $this
 * @var app\modules\page\models\Page $page
 * @var app\modules\service\models\Service|null $service
 * @var app\modules\project\models\Project[] $projects
 * @var app\modules\page\models\Faq[] $faq
 */

use app\components\Content;

$name = $service?->Name ?: $page->Name;
$crumb = $name;
[$leadBlock, $faqBlock, $crumbs, $form] = require __DIR__ . '/_shared.php';

$hero = Content::block($page, 'Hero', [
    'Title' => $name,
    'Text' => (string) ($service?->ShortDescription ?? ''),
    'LinkText' => 'Заказать проект',
    'LinkUrl' => '#lead',
]);
$stages = Content::block($page, 'Stages', [
    'Label' => 'Этапы работ',
    'Title' => '',
    'Text' => '',
    'Items' => [['Title' => '', 'Text' => '']],
]);
$stages->Items = array_values(array_filter($stages->Items, static fn ($item) => trim((string) ($item['Title'] ?? '')) !== ''));
$projectsBlock = Content::block($page, 'Projects', [
    'Label' => 'Реализованные проекты',
    'Title' => "Объекты\nAVOXE CINEMA",
    'LinkText' => 'Все проекты',
    'LinkUrl' => '/projects',
]);

$cover = $service?->cover ?? $service?->image;
?>

<?= $this->render('@app/views/sections/page-hero', [
    'block' => $hero,
    'title' => $page->H1 ?: $hero->Title,
    'image' => 'services-hero.webp',
    'imageUrl' => $cover?->getUrl(),
    'crumbs' => $crumbs,
]) ?>
<?php if ($stages->Items): ?>
    <?= $this->render('@app/views/sections/stages', ['block' => $stages]) ?>
<?php endif; ?>
<?php if ($projects): ?>
    <?= $this->render('@app/views/sections/projects-teaser', ['block' => $projectsBlock, 'projects' => array_slice($projects, 0, 3)]) ?>
<?php endif; ?>
<?= $this->render('@app/views/sections/lead', ['block' => $leadBlock, 'form' => $form]) ?>
<?= $this->render('@app/views/sections/faq', ['block' => $faqBlock, 'items' => $faq]) ?>
