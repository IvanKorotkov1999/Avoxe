<?php

/**
 * Projects page.
 *
 * @var yii\web\View $this
 * @var app\modules\page\models\Page $page
 * @var app\modules\project\models\Project[] $projects
 * @var yii\data\Pagination $pagination
 * @var app\modules\page\models\Faq[] $faq
 */

use app\components\Content;
use app\helpers\Ui;
use yii\helpers\Html;

$hero = Content::block($page, 'Hero', [
    'Title' => "Проекты, созданные\nдля впечатлений",
    'Text' => 'Реализованные домашние кинотеатры и мебельные решения: изучите готовые объекты и выберите близкое направление.',
    'LinkText' => 'Начать проект',
    'LinkUrl' => '#lead',
]);
$list = Content::block($page, 'List', [
    'Label' => 'Реализованные проекты',
    'Title' => "Объекты\nAVOXE CINEMA",
]);
$scenarios = Content::block($page, 'Scenarios', [
    'Label' => 'Услуги',
    'Title' => "Найдите близкий вам\nсценарий",
    'Text' => 'Выберите направление и перейдите к странице с подробным содержанием и составом работ.',
    'LinkText' => 'Все услуги',
    'LinkUrl' => '/services',
    'Items' => [
        ['Title' => 'Домашний кинозал', 'Text' => 'Комплексная реализация пространства от проекта до настройки.', 'Url' => '/services/home-cinema-turnkey'],
        ['Title' => 'Проектирование домашних кинотеатров', 'Text' => 'Документация, планировка, акустика и инженерная координация.', 'Url' => '/services/design'],
        ['Title' => 'Мебель', 'Text' => 'Каталог моделей кресел и решения для интеграции в проект.', 'Url' => '/catalog'],
        ['Title' => 'AV-интеграция', 'Text' => 'Подбор компонентов, монтаж и настройка системы.', 'Url' => '/services/av-equipment'],
    ],
]);
$production = Content::block($page, 'Production', [
    'Label' => 'Индивидуальные решения для вашего кинозала',
    'Title' => "От готового объекта\nк нужному направлению",
    'Text' => 'Изучите отдельные составляющие мебельного решения для домашнего кинотеатра.',
    'LinkText' => 'Производство AVOXE CINEMA',
    'LinkUrl' => '/production',
    'Items' => [
        ['Title' => 'Кресла-реклайнеры', 'Text' => 'Посадка и габариты проверяются с учётом планировки и обзора экрана.', 'Url' => '/catalog'],
        ['Title' => 'Порталы и ниши', 'Text' => 'Экранная зона и оборудование в согласованном интерьерном решении.', 'Url' => '/services/joinery'],
        ['Title' => 'Акустические панели', 'Text' => 'Элементы, связанные с акустической задачей и отделкой помещения.', 'Url' => '/services/decorative-finishing'],
        ['Title' => 'Мягкая и корпусная мебель', 'Text' => 'Изделия и детали по размерам и задачам конкретного проекта.', 'Url' => '/custom-furniture'],
    ],
]);
$leadBlock = Content::block($page, 'Lead', [
    'Label' => 'AVOXE CINEMA / Обращение',
    'Title' => "Расскажите о\nбудущем кинозале",
    'Text' => 'Опишите свою идею или задачу, а мы предложим лучшие решения! При наличии, отправьте план или визуализацию, фотографию или техническое задание.',
]);
$faqBlock = Content::block($page, 'Faq', [
    'Label' => 'FAQ',
    'Title' => 'Часто задаваемые вопросы',
    'Text' => 'Ответы на вопросы о проектировании, комплектации, реализации и мебели для домашнего кинозала.',
]);
$offset = $pagination->offset;
?>

<?= $this->render('@app/views/sections/page-hero', [
    'block' => $hero,
    'title' => $page->H1 ?: $hero->Title,
    'image' => 'project-04.webp',
    'position' => '50% 69%',
    'crumbs' => [['Проекты AVOXE CINEMA']],
]) ?>

<section class="section projects" id="projects">
    <div class="heading" data-reveal>
        <p class="eyebrow"><?= Html::encode($list->Label) ?></p>
        <h2 class="h2"><?= Ui::lines($list->Title) ?></h2>
    </div>
    <div class="projects__grid">
        <?php foreach ($projects as $index => $project): ?>
            <a class="frame project-card project-card--wide" href="/projects/<?= Html::encode($project->Slug) ?>" data-reveal style="--reveal-order: <?= $index % 2 ?>">
                <?php if ($project->cover): ?>
                    <img src="<?= Html::encode($project->cover->getUrl()) ?>" alt="<?= Html::encode($project->cover->Alt ?: $project->Name) ?>" loading="lazy">
                <?php endif; ?>
                <div class="project-card__body">
                    <span class="num project-card__num"><?= Ui::num($offset + $index + 1) ?></span>
                    <h3 class="project-card__title"><?= Html::encode($project->Name) ?></h3>
                    <p class="project-card__text"><?= Html::encode($project->ShortDescription) ?></p>
                    <div class="project-card__arrow"><?= Ui::arrow() ?></div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
    <?= $this->render('@app/views/partials/pager', ['pagination' => $pagination]) ?>
</section>

<section class="section section--alt scenarios">
    <div class="scenarios__head" data-reveal>
        <div class="heading">
            <p class="eyebrow"><?= Html::encode($scenarios->Label) ?></p>
            <h2 class="h2"><?= Ui::lines($scenarios->Title) ?></h2>
        </div>
        <p class="scenarios__note"><?= Html::encode($scenarios->Text) ?></p>
    </div>
    <ul class="scenarios__list" data-reveal>
        <?php foreach ($scenarios->Items as $index => $item): ?>
            <li>
                <a class="scenarios__row" href="<?= Html::encode($item['Url'] ?? $scenarios->LinkUrl) ?>">
                    <span class="num"><?= Ui::num($index + 1) ?></span>
                    <span>
                        <span class="scenarios__title"><?= Html::encode($item['Title']) ?></span>
                        <span class="scenarios__text"><?= Html::encode($item['Text']) ?></span>
                    </span>
                    <?= Ui::arrow() ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
    <div class="section__more"><?= Ui::linkArrow($scenarios->LinkText, $scenarios->LinkUrl) ?></div>
</section>

<?= $this->render('@app/views/sections/production', ['block' => $production]) ?>
<?= $this->render('@app/views/sections/lead', ['block' => $leadBlock, 'form' => ['formType' => 'Estimate']]) ?>
<?= $this->render('@app/views/sections/faq', ['block' => $faqBlock, 'items' => $faq]) ?>
