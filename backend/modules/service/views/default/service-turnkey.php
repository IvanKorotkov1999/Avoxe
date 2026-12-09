<?php

/**
 * Service: turnkey home cinema.
 *
 * @var yii\web\View $this
 * @var app\modules\page\models\Page $page
 * @var app\modules\service\models\Service|null $service
 * @var app\modules\project\models\Project[] $projects
 * @var app\modules\page\models\Faq[] $faq
 */

use app\components\Content;

$crumb = 'Домашние кинотеатры под ключ';
[$leadBlock, $faqBlock, $crumbs, $form] = require __DIR__ . '/_shared.php';

$hero = Content::block($page, 'Hero', [
    'Title' => "Домашний кинотеатр\nпод ключ",
    'Text' => 'Комплексная реализация от обследования помещения, изготовления мебели до монтажа и настройки системы.',
    'LinkText' => 'Начать проект',
    'LinkUrl' => '#lead',
]);
$stages = Content::block($page, 'Stages', [
    'Label' => 'Этапы реализации',
    'Title' => "От исходной задачи до\nнастроенной системы",
    'Text' => 'Восемь этапов связаны в один процесс. Конкретный состав и сроки работ определяются после оценки объекта.',
    'Items' => [
        ['Title' => 'Замеры и проектирование', 'Text' => 'Изучаем помещение, пожелания и ограничения.'],
        ['Title' => 'AV-оборудование', 'Text' => 'Подбор и монтаж компонентов системы.'],
        ['Title' => 'Декорирование', 'Text' => 'Звукокоррекция и отделка помещения.'],
        ['Title' => 'Дизайн и отделка', 'Text' => 'Увязываем технические требования с интерьером.'],
        ['Title' => 'Кресла-реклайнеры', 'Text' => 'Изготовление мебели индивидуально под клиента.'],
        ['Title' => 'Монтаж и интеграция', 'Text' => 'Устанавливаем компоненты и соединяем их в единую систему.'],
        ['Title' => 'Настройка и калибровка', 'Text' => 'Настраиваем звук, изображение и управление.'],
        ['Title' => 'Сдача объекта', 'Text' => 'Проверяем качество и работоспособность готового кинозала.'],
    ],
]);
$projectsBlock = Content::block($page, 'Projects', [
    'Label' => 'Реализованные проекты',
    'Title' => "Объекты\nAVOXE CINEMA",
    'LinkText' => 'Все проекты',
    'LinkUrl' => '/projects',
]);
$related = Content::block($page, 'Related', [
    'Label' => 'Услуги',
    'Title' => "Важные направления\nодного проекта",
    'Text' => 'Комплексный домашний кинотеатр состоит из самостоятельных задач. Их важно согласовать до начала соответствующих работ.',
    'LinkText' => 'Все услуги',
    'LinkUrl' => '/services',
    'Items' => [
        ['Title' => 'Проектирование', 'Text' => 'Основа для согласования работ', 'Url' => '/services/design'],
        ['Title' => 'AV-оборудование', 'Text' => 'Компоненты системы', 'Url' => '/services/av-equipment'],
        ['Title' => 'Декорирование', 'Text' => 'Конструктивные решения под объект', 'Url' => '/services/decorative-finishing'],
        ['Title' => 'Кресла-реклайнеры', 'Text' => 'Подберём кресла с учётом планировки и обзора экрана', 'Url' => '/services/recliners'],
    ],
]);
?>

<?= $this->render('@app/views/sections/page-hero', [
    'block' => $hero,
    'title' => $page->H1 ?: $hero->Title,
    'image' => 'svc-turnkey.webp',
    'position' => '95% 68%',
    'zoom' => 1.048,
    'shade' => [42, 0.06],
    'crumbs' => $crumbs,
]) ?>
<?= $this->render('@app/views/sections/stages', ['block' => $stages]) ?>
<?= $this->render('@app/views/sections/projects-teaser', ['block' => $projectsBlock, 'projects' => $projects, 'wide' => true]) ?>
<?= $this->render('@app/views/sections/production', [
    'block' => $related,
    'image' => 'turnkey-related.webp',
    'imageAlt' => 'Проект домашнего кинотеатра на мониторе и планшете',
    'titleClass' => 'h2--62',
]) ?>
<?= $this->render('@app/views/sections/lead', ['block' => $leadBlock, 'form' => $form]) ?>
<?= $this->render('@app/views/sections/faq', ['block' => $faqBlock, 'items' => $faq]) ?>
