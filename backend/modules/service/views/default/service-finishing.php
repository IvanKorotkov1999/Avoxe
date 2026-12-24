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
    'Text' => 'Акустические элементы и декоративные поверхности должны быть не только красивыми, но и функциональными - выполнять функцию коррекции звука.',
    'Items' => [
        ['Title' => 'Акустические элементы', 'Text' => 'Изготавливаем эксклюзивные декоративные панели под интерьер.'],
        ['Title' => 'Фактурные решения', 'Text' => 'Предлагаем большой выбор материалов, фактур и оттенков.'],
        ['Title' => 'Интеграция в интерьер', 'Text' => 'Продумываем узлы, в которых отделка встречается с инженерными решениями.'],
        ['Title' => 'Результат', 'Text' => 'Декоративная отделка дополняет интерьер и выполняет функцию коррекции звука'],
    ],
]);
$gallery = Content::block($page, 'Gallery', [
    'Items' => [
        ['Title' => 'Декоративные панели', 'Text' => 'Создаём панели, подбирая материалы, фактуры и отделку под индивидуальный проект.', 'Photos' => "joinery-7.webp\njoinery-8.webp"],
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
    'Label' => 'Согласованный интерьер',
    'Title' => "Единый образ\nдомашнего кинозала",
    'Text' => 'Мебель, фактуры и декоративные поверхности должны сочетаться с техническими решениями.',
    'LinkText' => 'Производство AVOXE CINEMA',
    'LinkUrl' => '/production',
    'Items' => [
        ['Title' => 'Кресла-реклайнеры', 'Text' => 'Изготавливаются на собственном производстве под проект.', 'Url' => '/services/recliners'],
        ['Title' => 'Корпусная мебель', 'Text' => 'Разрабатывается с учетом требований и параметров оборудования.', 'Url' => '/services/joinery'],
        ['Title' => 'Акустические панели', 'Text' => 'Дополняют интерьер и выполняют функцию звукокоррекции помещения.', 'Url' => '/services/soundproofing'],
        ['Title' => 'Комплексная реализация', 'Text' => 'Домашний кинозал под ключ.', 'Url' => '/services/home-cinema-turnkey'],
    ],
]);
?>

<?= $this->render('@app/views/sections/page-hero', [
    'block' => $hero,
    'title' => $page->H1 ?: $hero->Title,
    'image' => 'hero-finishing.webp',
    'crumbs' => $crumbs,
]) ?>
<?= $this->render('@app/views/sections/stages', ['block' => $stages, 'plain' => true, 'alt' => true, 'mod' => 'cycle--roomy']) ?>
<?= $this->render('@app/views/sections/photo-rows', ['block' => $gallery, 'flipFirst' => true, 'mod' => 'makes--single']) ?>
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
