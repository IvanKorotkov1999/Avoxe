<?php

/**
 * Service: home cinema design.
 *
 * @var yii\web\View $this
 * @var app\modules\page\models\Page $page
 * @var app\modules\service\models\Service|null $service
 * @var app\modules\project\models\Project[] $projects
 */

use app\components\Content;

$crumb = 'Проектирование домашних кинотеатров';
[$leadBlock, , $crumbs, $form] = require __DIR__ . '/_shared.php';

$hero = Content::block($page, 'Hero', [
    'Title' => "Проектирование\nдомашних кинотеатров",
    'Text' => 'Проектная документация связывает архитектуру и акустические свойства помещения с оборудованием до начала реализации.',
    'LinkText' => 'Заказать проект',
    'LinkUrl' => '#lead',
]);
$docs = Content::block($page, 'Docs', [
    'Label' => 'Документация',
    'Title' => "Проектные материалы\nдля реализации",
    'Text' => 'Документы описывают пространственные и технические решения кинотеатра, которые должны быть согласованы до начала соответствующих работ.',
    'Items' => [
        ['Title' => 'Концепция кинозала', 'Text' => 'Общая планировочная идея, расположение зон и архитектурное решение с учётом особенностей помещения.'],
        ['Title' => 'План помещения', 'Text' => 'Геометрия, размеры, ограничения и расположение ключевых элементов кинозала.'],
        ['Title' => 'План посадочных мест', 'Text' => 'Количество кресел, расположение рядов, расстояния между ними и линии обзора экрана.'],
        ['Title' => 'План экрана и проекции', 'Text' => 'Расположение экрана и проектора с учётом размеров помещения, посадочных мест и геометрии кинозала.'],
        ['Title' => 'План акустики', 'Text' => 'Расположение акустических систем, акустический расчёт и решения по звукокоррекции помещения.'],
        ['Title' => 'Визуализация', 'Text' => 'Показываем, как будет выглядеть ваш будущий кинозал.'],
        ['Title' => 'Инженерные трассы и спецификация', 'Text' => 'Схемы прокладки кабелей и точек подключения, перечень оборудования и его технические характеристики.'],
    ],
]);
$projectsBlock = Content::block($page, 'Projects', [
    'Label' => 'Проекты AVOXE CINEMA',
    'Title' => "Реализованные\nдомашние кинотеатры",
    'LinkText' => 'Все проекты',
    'LinkUrl' => '/projects',
]);
$related = Content::block($page, 'Related', [
    'Label' => 'Связанные решения',
    'Title' => "Проектирование\nзадаёт основу\nреализации",
    'Text' => 'Планы и спецификации должны учитывать реальные условия помещения, доступные проходы, расположение оборудования и требования к акустике.',
    'LinkText' => 'Все услуги',
    'LinkUrl' => '/services',
    'Items' => [
        ['Title' => 'Кинотеатр под ключ', 'Text' => 'Проектирование в составе комплексной работы', 'Url' => '/services/home-cinema-turnkey'],
        ['Title' => 'Звукоизоляция', 'Text' => 'Конструктивные решения под объект, учитывается на ранней стадии', 'Url' => '/services/soundproofing'],
        ['Title' => 'AV-оборудование', 'Text' => 'Планирование размещения и подключения', 'Url' => '/services/av-equipment'],
        ['Title' => 'Кресла-реклайнеры', 'Text' => 'Спроектируем и создадим кресла с учётом планировки и обзора экрана', 'Url' => '/services/recliners'],
    ],
]);
?>

<?= $this->render('@app/views/sections/page-hero', [
    'block' => $hero,
    'title' => $page->H1 ?: $hero->Title,
    'image' => 'svc-design.webp',
    'position' => '79% 50%',
    'zoom' => 1.013,
    'shade' => [72, 0.06],
    'crumbs' => $crumbs,
]) ?>
<?= $this->render('@app/views/sections/feature-list', ['block' => $docs, 'image' => 'design-docs.webp', 'imageOpacity' => 0.6]) ?>
<?= $this->render('@app/views/sections/projects-teaser', ['block' => $projectsBlock, 'projects' => array_slice($projects, 0, 3)]) ?>
<?= $this->render('@app/views/sections/production', [
    'block' => $related,
    'image' => 'design-related.webp',
    'imageAlt' => 'Схема домашнего кинотеатра',
    'imageOpacity' => 0.6,
    'titleClass' => 'h2--62',
]) ?>
<?= $this->render('@app/views/sections/lead', ['block' => $leadBlock, 'form' => $form]) ?>
