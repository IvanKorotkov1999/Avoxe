<?php

/**
 * Service: decorative finishing and sound correction.
 *
 * @var yii\web\View $this
 * @var app\modules\page\models\Page $page
 * @var app\modules\service\models\Service|null $service
 * @var app\modules\project\models\Project[] $projects
 * @var app\modules\page\models\Faq[] $faq
 */

use app\components\Content;

$crumb = 'Декоративная отделка и звукокоррекция';
[$leadBlock, $faqBlock, $crumbs, $form] = require __DIR__ . '/_shared.php';
$lead = Content::block($page, 'Lead', [
    'Title' => "Расскажите\nо будущем кинозале",
    'Text' => 'Опишите свою идею или задачу, а мы предложим лучшие решения! При наличии, отправьте план или визуализацию, фотографию или техническое задание.',
]);
$leadBlock->Title = $lead->Title;
$leadBlock->Text = $lead->Text;

$hero = Content::block($page, 'Hero', [
    'Title' => "Декоративная отделка\nи звукокоррекция",
    'Text' => "Материалы, геометрия поверхностей и акустические элементы\nпроектируются как часть общего интерьера.",
    'LinkText' => 'Заказать проект',
    'LinkUrl' => '#lead',
]);
$stages = Content::block($page, 'Stages', [
    'Label' => 'Интеграция',
    'Title' => "От материала к\nцелостному интерьеру",
    'Text' => 'Акустические элементы, декоративные поверхности и архитектурные детали должны быть согласованы по расположению, геометрии и внешнему виду.',
    'Items' => [
        ['Title' => 'Акустические элементы', 'Text' => 'Подберём тип и расположение элементов для проекта.'],
        ['Title' => 'Материалы и фактуры', 'Text' => 'Сочетание поверхностей, текстур и оттенков.'],
        ['Title' => 'Интеграция в стены и потолок', 'Text' => 'Примыкания и узлы, в которых отделка встречается с инженерными решениями.'],
        ['Title' => 'Готовый интерьер', 'Text' => 'Общий вид пространства после завершения работ.'],
    ],
]);
$projectsBlock = Content::block($page, 'Projects', [
    'Label' => 'Портфолио',
    'Title' => "Проекты\nAVOXE CINEMA",
    'LinkText' => 'Все проекты',
    'LinkUrl' => '/projects',
    'Text' => 'Галерея готовых интерьеров и деталей, где отделочные материалы и акустические элементы выполнены как согласованная система.',
]);
$related = Content::block($page, 'Related', [
    'Label' => 'Материалы и интерьер',
    'Title' => "Отделка согласуется с\nакустикой и мебелью",
    'Text' => 'Фактуры, панели, примыкания и декоративные поверхности должны сочетаться с техническими решениями и архитектурой помещения.',
    'LinkText' => 'Производство AVOXE CINEMA',
    'LinkUrl' => '/production',
    'Items' => [
        ['Title' => 'Кресла-реклайнеры', 'Text' => 'Модель подбирается с учётом планировки и обзора экрана.', 'Url' => '/services/recliners'],
        ['Title' => 'Порталы и ниши', 'Text' => 'Экранная зона и оборудование в согласованном интерьерном решении.', 'Url' => '/services/joinery'],
        ['Title' => 'Акустические панели', 'Text' => 'Элементы, связанные с акустической задачей и отделкой помещения.', 'Url' => '/services/soundproofing'],
        ['Title' => 'Домашний кинотеатр под ключ', 'Text' => 'Комплексная реализация', 'Url' => '/services/home-cinema-turnkey'],
    ],
]);
?>

<?= $this->render('@app/views/sections/page-hero', [
    'block' => $hero,
    'title' => $page->H1 ?: $hero->Title,
    'image' => 'hero-finishing.webp',
    'crumbs' => $crumbs,
]) ?>
<?= $this->render('@app/views/sections/stages', ['block' => $stages, 'plain' => true, 'mod' => 'cycle--roomy']) ?>
<?= $this->render('@app/views/sections/projects-teaser', ['block' => $projectsBlock, 'projects' => array_slice($projects, 0, 3)]) ?>
<?= $this->render('@app/views/sections/production', [
    'block' => $related,
    'image' => 'finishing-related.webp',
    'imageAlt' => 'Домашний кинозал с декоративной отделкой',
    'imageOpacity' => 0.6,
    'mod' => 'production--raise production--deep',
    'titleClass' => 'h2--62',
]) ?>
<?= $this->render('@app/views/sections/lead', ['block' => $leadBlock, 'form' => $form]) ?>
<?= $this->render('@app/views/sections/faq', ['block' => $faqBlock, 'items' => $faq]) ?>
