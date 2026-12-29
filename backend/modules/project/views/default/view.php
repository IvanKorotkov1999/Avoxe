<?php

/**
 * Project (case) page.
 *
 * @var yii\web\View $this
 * @var app\modules\project\models\Project $project
 * @var app\modules\page\models\Faq[] $faq
 */

use app\components\Content;
use app\helpers\Ui;
use yii\helpers\Html;
use yii\helpers\Json;

$name = $project->H1 ?: $project->Name;

// The cover opens the slider, the gallery photos follow it.
$photos = [];
if ($project->cover) {
    $photos[] = [$project->cover->getUrl(), $project->cover->Alt ?: $project->Name];
}
foreach ($project->gallery as $item) {
    if ($item->media && $item->MediaId !== $project->CoverId) {
        $photos[] = [$item->media->getUrl(), $item->media->Alt ?: $project->Name];
    }
}
$gallery = Json::encode(array_column($photos, 0));
$thumbs = array_slice($photos, 1, 2, true);

$facts = array_filter([
    'Город' => $project->City,
    'Площадь' => $project->Area,
    'Состав работ' => $project->Works,
], static fn ($value) => trim((string) $value) !== '');

$chapters = array_filter([
    'Задача проекта' => $project->Task,
    'Проект и согласование' => $project->Solution,
    'Монтаж и интеграция' => $project->Integration,
    'Готовый кинозал' => $project->Result,
], static fn ($value) => trim((string) $value) !== '');

$lead = Content::block(null, 'Lead', [
    'Label' => 'AVOXE CINEMA / Обращение',
    'Title' => "Понравился\nпроект?",
    'Text' => 'Опишите свою идею или задачу, а мы предложим лучшие решения! При наличии, отправьте план или визуализацию, фотографию или техническое задание.',
]);
$faqBlock = Content::block(null, 'Faq', [
    'Label' => 'FAQ',
    'Title' => 'Часто задаваемые вопросы',
    'Text' => 'Ответы на вопросы о проектировании, комплектации, реализации и мебели для домашнего кинозала.',
]);
?>
<section class="section project-view">
    <?= $this->render('@app/views/partials/crumbs', ['crumbs' => [['Проекты', '/projects'], [$project->Name, null]]]) ?>
    <h1 class="project-view__title"><?= Html::encode($name) ?></h1>
    <?php if (trim((string) $project->ShortDescription) !== ''): ?>
        <p class="project-view__text"><?= Ui::lines($project->ShortDescription) ?></p>
    <?php endif; ?>

    <?php if ($facts): ?>
        <dl class="project-view__facts">
            <?php foreach ($facts as $label => $value): ?>
                <div class="project-view__fact">
                    <dt><?= $label ?></dt>
                    <dd><?= Html::encode($value) ?></dd>
                </div>
            <?php endforeach; ?>
        </dl>
    <?php endif; ?>

    <?php if ($photos): ?>
        <div class="frame project-view__slider" data-photo-slider data-reveal>
            <div class="project-view__track" data-photo-track>
                <?php foreach ($photos as $index => [$url, $alt]): ?>
                    <img src="<?= Html::encode($url) ?>" alt="<?= Html::encode($alt) ?>"<?= $index ? ' loading="lazy"' : ' fetchpriority="high"' ?>>
                <?php endforeach; ?>
            </div>
            <?php if (count($photos) > 1): ?>
                <?php foreach (['prev' => 'Предыдущее фото', 'next' => 'Следующее фото'] as $dir => $label): ?>
                    <button class="project-view__arrow project-view__arrow--<?= $dir ?>" type="button" data-photo-<?= $dir ?> aria-label="<?= $label ?>">
                        <svg viewBox="0 0 28 28" fill="none" aria-hidden="true"><path d="M28 2.634 6.258 13.928v.144L28 25.366 26.641 28 0 14.072v-.144L26.641 0 28 2.634Z" fill="currentColor"/></svg>
                    </button>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <?php if ($thumbs): ?>
            <div class="project-view__thumbs">
                <?php foreach ($thumbs as $index => [$url, $alt]): ?>
                    <button class="frame project-view__thumb" type="button" data-gallery="<?= Html::encode($gallery) ?>" data-gallery-index="<?= $index ?>" aria-label="Открыть фото: <?= Html::encode($alt) ?>" data-reveal>
                        <img src="<?= Html::encode($url) ?>" alt="<?= Html::encode($alt) ?>" loading="lazy">
                    </button>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if (count($photos) > 1): ?>
            <div class="project-view__more">
                <button class="link-arrow project-view__gallery" type="button" data-gallery="<?= Html::encode($gallery) ?>" aria-label="Галерея проекта">
                    <span>Галерея</span>
                    <?= Ui::icon('search-eye') ?>
                </button>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</section>

<?php if ($chapters): ?>
    <section class="section section--alt project-story">
        <div class="heading" data-reveal>
            <p class="eyebrow">История реализации проекта</p>
            <h2 class="h2">От исходной задачи к<br>готовому пространству</h2>
        </div>
        <ol class="project-story__grid" style="--columns: <?= count($chapters) ?>">
            <?php $index = 0; ?>
            <?php foreach ($chapters as $title => $text): ?>
                <li class="project-story__item" data-reveal style="--reveal-order: <?= $index ?>">
                    <span class="project-story__num"><?= Ui::num(++$index) ?></span>
                    <div>
                        <h3 class="project-story__title"><?= $title ?></h3>
                        <p class="project-story__text"><?= Ui::lines($text) ?></p>
                    </div>
                </li>
            <?php endforeach; ?>
        </ol>
    </section>
<?php endif; ?>

<?= $this->render('@app/views/sections/lead', ['block' => $lead, 'form' => ['formType' => 'Estimate']]) ?>
<?= $this->render('@app/views/sections/faq', ['block' => $faqBlock, 'items' => $faq]) ?>
