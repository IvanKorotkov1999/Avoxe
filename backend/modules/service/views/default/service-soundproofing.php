<?php

/**
 * Service: soundproofing.
 *
 * @var yii\web\View $this
 * @var app\modules\page\models\Page $page
 * @var app\modules\service\models\Service|null $service
 * @var app\modules\project\models\Project[] $projects
 */

use app\components\Content;

$crumb = 'Звукоизоляционные решения';
[$leadBlock, , $crumbs, $form] = require __DIR__ . '/_shared.php';

$hero = Content::block($page, 'Hero', [
    'Title' => "Звукоизоляционные\nрешения",
    'Text' => 'Подбираем конструктивные решения с учётом путей передачи звука, конструкции здания и требований объекта.',
    'LinkText' => 'Заказать проект',
    'LinkUrl' => '#lead',
]);
$stages = Content::block($page, 'Stages', [
    'Label' => 'Этапы работ',
    'Title' => "Решение начинается\nс диагностики",
    'Text' => 'Звукоизоляция требует понимания конструкции помещения и того, каким путём шум проходит в соседние пространства. Универсального узла для каждого объекта нет.',
    'Items' => [
        ['Title' => 'Определяем пути передачи звука', 'Text' => 'Проверяем возможные пути через стены, перекрытия, двери и инженерные проходки.'],
        ['Title' => 'Разные задачи — разные решения', 'Text' => 'Разделяем звукоизоляцию, снижение структурного шума и акустическую коррекцию: они решают разные задачи.'],
        ['Title' => 'Учитываем конструкцию здания', 'Text' => 'Решение зависит от материалов, сопряжений, доступной толщины и ограничений объекта.'],
    ],
]);
$projectsBlock = Content::block($page, 'Projects', [
    'Label' => 'Реализованные проекты',
    'Title' => "Звукоизоляционные\nрешения в проектах",
    'LinkText' => 'Все проекты',
    'LinkUrl' => '/projects',
]);
$related = Content::block($page, 'Related', [
    'Label' => 'Связанные технические задачи',
    'Title' => "Звук зависит\nот конструкции помещения",
    'Text' => 'Звукоизоляция, акустическая коррекция и настройка системы решают разные задачи. Их следует учитывать в составе общего проекта.',
    'LinkText' => 'Все услуги',
    'LinkUrl' => '/services',
    'Items' => [
        ['Title' => 'Проектирование', 'Text' => 'Планы и техническая координация', 'Url' => '/services/design'],
        ['Title' => 'Отделка и звукокоррекция', 'Text' => 'Материалы и акустические элементы', 'Url' => '/services/decorative-finishing'],
        ['Title' => 'AV-оборудование', 'Text' => 'Подбор компонентов и установка', 'Url' => '/services/av-equipment'],
        ['Title' => 'Домашний кинотеатр под ключ', 'Text' => 'Комплексная реализация', 'Url' => '/services/home-cinema-turnkey'],
    ],
]);
?>

<?= $this->render('@app/views/sections/page-hero', [
    'block' => $hero,
    'title' => $page->H1 ?: $hero->Title,
    'image' => 'svc-soundproofing.webp',
    'position' => '2% 55%',
    'zoom' => 1.1,
    'shade' => [73, 0.3],
    'crumbs' => $crumbs,
]) ?>
<?= $this->render('@app/views/sections/stages', ['block' => $stages]) ?>
<?= $this->render('@app/views/sections/projects-teaser', ['block' => $projectsBlock, 'projects' => array_slice($projects, 0, 3)]) ?>
<?= $this->render('@app/views/sections/production', [
    'block' => $related,
    'image' => 'soundproofing-related.webp',
    'imageAlt' => 'Кинотеатр с шумоизоляцией в разрезе',
    'imageOpacity' => 0.5,
    'titleClass' => 'h2--62',
]) ?>
<?= $this->render('@app/views/sections/lead', ['block' => $leadBlock, 'form' => $form]) ?>
