<?php

/**
 * Service: AV equipment selection and installation.
 *
 * @var yii\web\View $this
 * @var app\modules\page\models\Page $page
 * @var app\modules\service\models\Service|null $service
 * @var app\modules\project\models\Project[] $projects
 */

use app\components\Content;
use app\helpers\Ui;
use yii\helpers\Html;

$crumb = 'Подбор и монтаж AV-оборудования';
[$leadBlock, , $crumbs, $form] = require __DIR__ . '/_shared.php';
$leadBlock->Title = Content::block($page, 'Lead', ['Title' => "Подберём систему\nпод пространство"])->Title;

$hero = Content::block($page, 'Hero', [
    'Title' => "Подбор и монтаж\nAV-оборудования",
    'Text' => 'Подбираем совместимые компоненты и интегрируем их в помещение с учётом задач изображения, звука и управления.',
    'LinkText' => 'Заказать проект',
    'LinkUrl' => '#lead',
]);
$components = Content::block($page, 'Components', [
    'Label' => 'Компоненты системы',
    'Title' => "Каждый компонент\nвыполняет свою задачу",
    'Text' => 'Подбор ведётся по параметрам помещения, совместимости устройств и желаемому сценарию использования.',
    'Items' => [
        ['Title' => 'Экран и проектор', 'Text' => 'Основа изображения в домашнем кинотеатре: от их связки зависит качество картинки.'],
        ['Title' => 'Акустические системы', 'Text' => 'Это «голос» домашнего кинотеатра, который создаёт эффект звукового погружения.'],
        ['Title' => 'Обработка звука', 'Text' => 'Процессор или AV‑ресивер декодирует аудиоформаты, выравнивает уровни и распределяет сигнал по каналам.'],
        ['Title' => 'Источники сигнала', 'Text' => 'Устройства выбора и воспроизведения контента: медиаплееры, Blu‑ray‑проигрыватели, игровые консоли.'],
        ['Title' => 'Система управления', 'Text' => 'Умная и понятная автоматизация для удобства использования.'],
        ['Title' => 'Коммутация', 'Text' => 'Качественные соединения и трассы, необходимые для согласованной работы системы.'],
    ],
]);
$stages = Content::block($page, 'Stages', [
    'Label' => 'Этапы интеграции',
    'Title' => "Монтаж, настройка,\nфинальная проверка",
    'Text' => 'После установки компоненты должны работать как согласованная система, а не как набор отдельных устройств.',
    'Items' => [
        ['Title' => 'Монтаж и интеграция', 'Text' => 'Устанавливаем компоненты и подключаем их по проектной схеме.'],
        ['Title' => 'Настройка и калибровка', 'Text' => 'Проверяем сигнальные цепочки, параметры оборудования и пользовательское управление.'],
        ['Title' => 'Финальная проверка', 'Text' => 'Проверяем согласованную работу системы в предусмотренном сценарии.'],
    ],
]);
$brands = Content::block($page, 'Brands', [
    'Title' => "Предлагаем оборудование\nот известных брендов",
]);
$projectsBlock = Content::block($page, 'Projects', [
    'Label' => 'Реализованные проекты',
    'Title' => "AV-системы\nв готовых кинозалах",
    'Text' => 'Примеры завершённых установок: изображение, акустические компоненты и аккуратно интегрированное оборудование.',
    'LinkText' => 'Все проекты',
    'LinkUrl' => '/projects',
]);
$related = Content::block($page, 'Related', [
    'Label' => 'Компоненты и интеграция',
    'Title' => "Оборудование должно\nработать как система",
    'Text' => 'Экран, акустика, усиление, источники сигнала и управление подбираются с учётом помещения и должны быть согласованы между собой.',
    'LinkText' => 'Все услуги',
    'LinkUrl' => '/services',
    'Items' => [
        ['Title' => 'Проектирование системы', 'Text' => 'Основа для согласования работ', 'Url' => '/services/design'],
        ['Title' => 'Подбор оборудования', 'Text' => 'Спецификация с подробным описанием', 'Url' => '#lead'],
        ['Title' => 'Монтаж и настройка', 'Text' => 'Установка оборудования квалифицированными специалистами', 'Url' => '/services/home-cinema-turnkey'],
        ['Title' => 'Автоматизация', 'Text' => 'Программирование системы и сценариев управления', 'Url' => '/services/smart-home'],
    ],
]);
// Logos as placed in the mockup: [file, name, display height].
$logos = [
    ['logo-sony.svg', 'Sony', 38],
    ['logo-bw.svg', 'Bowers & Wilkins', 28],
    ['logo-jvc.png', 'JVC', 35],
    ['logo-harman.png', 'Harman Kardon', 42],
    ['logo-osd.png', 'OSD Audio', 77],
    ['logo-focal.png', 'Focal', 37],
    ['logo-kef.svg', 'KEF', 54],
    ['logo-denon.png', 'Denon', 30],
    ['logo-marantz.svg', 'Marantz', 18],
    ['logo-mk-sound.png', 'M&K Sound', 92],
    ['logo-trinnov.png', 'Trinnov', 52],
    ['logo-dreamvision.svg', 'DreamVision', 92],
];
?>

<?= $this->render('@app/views/sections/page-hero', [
    'block' => $hero,
    'title' => $page->H1 ?: $hero->Title,
    'image' => 'svc-av.webp',
    'position' => '77% 19%',
    'shade' => [72, 0.06],
    'crumbs' => $crumbs,
]) ?>
<?= $this->render('@app/views/sections/feature-list', ['block' => $components, 'image' => 'av-components.webp', 'imageOpacity' => 0.7, 'tall' => true, 'mod' => 'feature-list--speakers',
    'imageSize' => [1500, 1000],
    'drivers' => [
        [573, 349, 76, 'bass'], [581, 561, 76, 'bass'], [573, 168, 38, 'mid'],
        [931, 349, 76, 'bass'], [926, 561, 76, 'bass'], [928, 168, 38, 'mid'],
    ]]) ?>
<?= $this->render('@app/views/sections/stages', ['block' => $stages, 'alt' => true]) ?>

<section class="section brands">
    <h2 class="h2" data-reveal><?= Ui::lines($brands->Title) ?></h2>
    <?php // The list is repeated once so that the row can scroll endlessly. ?>
    <div class="brands__marquee" data-reveal>
        <?php foreach ([false, true] as $copy): ?>
            <ul class="brands__list"<?= $copy ? ' aria-hidden="true"' : '' ?>>
                <?php foreach ($logos as [$file, $name, $height]): ?>
                    <li><img src="<?= Ui::staticUrl($file) ?>" alt="<?= $copy ? '' : Html::encode($name) ?>" height="<?= $height ?>" style="height: <?= $height ?>px" loading="lazy"></li>
                <?php endforeach; ?>
            </ul>
        <?php endforeach; ?>
    </div>
</section>

<?= $this->render('@app/views/sections/projects-teaser', ['block' => $projectsBlock, 'projects' => array_slice($projects, 0, 3)]) ?>
<?= $this->render('@app/views/sections/production', [
    'block' => $related,
    'image' => 'av-related.webp',
    'imageAlt' => 'Комплект AV-оборудования домашнего кинотеатра',
    'titleClass' => 'h2--62',
    'links' => false,
]) ?>
<?= $this->render('@app/views/sections/lead', ['block' => $leadBlock, 'form' => $form]) ?>
