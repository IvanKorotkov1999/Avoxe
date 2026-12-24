<?php

/**
 * Service: recliners and upholstered furniture.
 *
 * @var yii\web\View $this
 * @var app\modules\page\models\Page $page
 * @var app\modules\service\models\Service|null $service
 * @var app\modules\project\models\Project[] $projects
 * @var app\modules\page\models\Faq[] $faq
 */

use app\components\Content;
use app\helpers\Ui;
use yii\helpers\Html;

$crumb = 'Кресла-реклайнеры и мягкая мебель';
[$leadBlock, $faqBlock, $crumbs, $form] = require __DIR__ . '/_shared.php';
$lead = Content::block($page, 'Lead', [
    'Title' => "Подберём мебель\nдля кинозала",
    'Text' => 'Опишите свою идею или задачу, а мы предложим лучшие решения! При наличии, отправьте план или визуализацию, фотографию или техническое задание.',
]);
$leadBlock->Title = $lead->Title;
$leadBlock->Text = $lead->Text;

$hero = Content::block($page, 'Hero', [
    'Title' => "Кресла-реклайнеры\nи мягкая мебель на заказ",
    'Text' => "Модели для домашних кинозалов с вниманием к пропорциям, посадке\nи компоновке в пространстве.",
    'LinkText' => 'Подобрать мебель',
    'LinkUrl' => '#lead',
]);
$catalog = Content::block($page, 'Catalog', [
    'Label' => 'Каталог кресел-реклайнеров',
    'Title' => "Выберите\nмодель кресла",
    'LinkText' => 'Открыть каталог',
    'LinkUrl' => '/catalog',
    'Items' => [
        ['Title' => 'Кресло-реклайнер Хэнкс', 'Text' => 'Хэнкс — современное кресло-реклайнер с выразительной формой, качественными материалами и продуманной эргономикой.'],
        ['Title' => 'Кресло-реклайнер Харди', 'Text' => 'Харди — воплощение классики, домашнего уюта и надежной функциональности. Сочетая в себе мягкую, обтекаемую эстетику.'],
        ['Title' => 'Кресло-реклайнер Николсон', 'Text' => 'Николсон — кресло с выразительным характером и продуманной эргономикой, созданное для комфортного отдыха.'],
        ['Title' => 'Кресло-реклайнер Иствуд', 'Text' => 'Иствуд — кресло с характерным силуэтом и массивной формой. Продуманная конструкция и глубокая посадка делают модель практичной.'],
    ],
]);
$choice = Content::block($page, 'Choice', [
    'Label' => 'Мебель для проекта',
    'Title' => "Модель выбирается\nвместе с планировкой",
    'Items' => [
        ['Title' => 'Планировка посадки', 'Text' => 'Количество мест и расположение кресел соотносятся с размерами комнаты.'],
        ['Title' => 'Проверка обзора', 'Text' => 'Учитывается линия видимости экрана с каждого места.'],
        ['Title' => 'Подбор модели', 'Text' => 'Сравниваются габариты и конструкция выбранных моделей.'],
        ['Title' => 'Согласование конфигурации', 'Text' => 'Перед заказом подтверждаются размеры, материалы и необходимые опции.'],
    ],
]);
$projectsBlock = Content::block($page, 'Projects', [
    'Label' => 'Портфолио',
    'Title' => "Проекты\nAVOXE CINEMA",
    'LinkText' => 'Все проекты',
    'LinkUrl' => '/projects',
]);
// Photos of the models, in the order of the cards.
$photos = ['recliner-hanks.webp', 'recliner-hardy.webp', 'recliner-nicholson.webp', 'recliner-eastwood.webp'];
?>

<?= $this->render('@app/views/sections/page-hero', [
    'block' => $hero,
    'title' => $page->H1 ?: $hero->Title,
    'image' => 'hero-recliners.webp',
    'crumbs' => $crumbs,
]) ?>

<section class="section models">
    <div class="heading" data-reveal>
        <p class="eyebrow"><?= Html::encode($catalog->Label) ?></p>
        <h2 class="h2"><?= Ui::lines($catalog->Title) ?></h2>
    </div>
    <ul class="models__grid">
        <?php foreach ($catalog->Items as $index => $item): ?>
            <li data-reveal style="--reveal-order: <?= $index % 4 ?>">
                <a class="models__card" href="<?= Html::encode($item['Url'] ?? $catalog->LinkUrl) ?>">
                    <?php if (isset($photos[$index])): ?>
                        <img class="models__photo" src="<?= Ui::staticUrl($photos[$index]) ?>" alt="<?= Html::encode($item['Title']) ?>" loading="lazy">
                    <?php else: ?>
                        <span class="models__photo"></span>
                    <?php endif; ?>
                    <span class="num"><?= Ui::num($index + 1) ?></span>
                    <span class="feature__title"><?= Html::encode($item['Title']) ?></span>
                    <span class="feature__text"><?= Html::encode($item['Text']) ?></span>
                    <?= Ui::arrow() ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
    <div class="section__more"><?= Ui::linkArrow($catalog->LinkText, $catalog->LinkUrl) ?></div>
</section>

<section class="section section--alt pairs">
    <div class="heading" data-reveal>
        <p class="eyebrow"><?= Html::encode($choice->Label) ?></p>
        <h2 class="h2"><?= Ui::lines($choice->Title) ?></h2>
    </div>
    <ol class="pairs__list" data-reveal>
        <?php foreach ($choice->Items as $index => $item): ?>
            <li class="pairs__item">
                <span class="num"><?= Ui::num($index + 1) ?></span>
                <div>
                    <h3 class="feature__title"><?= Html::encode($item['Title']) ?></h3>
                    <p class="feature__text"><?= Html::encode($item['Text']) ?></p>
                </div>
            </li>
        <?php endforeach; ?>
    </ol>
</section>

<?= $this->render('@app/views/sections/projects-teaser', ['block' => $projectsBlock, 'projects' => array_slice($projects, 0, 3), 'dark' => true]) ?>
<?= $this->render('@app/views/sections/lead', ['block' => $leadBlock, 'form' => $form]) ?>
<?= $this->render('@app/views/sections/faq', ['block' => $faqBlock, 'items' => $faq]) ?>
