<?php

/**
 * Three recent projects: one wide card and two narrow ones.
 *
 * @var yii\web\View $this
 * @var object $block                                  Label, Title, optional Text, LinkText, LinkUrl
 * @var app\modules\project\models\Project[] $projects
 * @var bool $dark                                     page background instead of the lighter one
 * @var bool $wide                                     2x2 grid of equal cards instead
 */

use app\helpers\Ui;
use yii\helpers\Html;

if (!$projects) {
    return;
}
$wide = !empty($wide);
?>
<section class="section <?= $wide ? 'projects' : (empty($dark) ? 'section--alt ' : '') . 'home-projects' ?>">
    <div class="cycle__head" data-reveal>
        <div class="heading">
            <p class="eyebrow"><?= Html::encode($block->Label) ?></p>
            <h2 class="h2"><?= Ui::lines($block->Title) ?></h2>
        </div>
        <?php if ($block->Text): ?>
            <p class="cycle__note"><?= Html::encode($block->Text) ?></p>
        <?php endif; ?>
    </div>
    <div class="<?= $wide ? 'projects__grid' : 'home-projects__grid' ?>">
        <?php foreach ($projects as $index => $project): ?>
            <a class="frame project-card<?= $wide ? ' project-card--wide' : '' ?>" href="/projects/<?= Html::encode($project->Slug) ?>" data-reveal style="--reveal-order: <?= $index % 3 ?>">
                <?php if ($project->cover): ?>
                    <img src="<?= Html::encode($project->cover->getUrl()) ?>" alt="<?= Html::encode($project->cover->Alt ?: $project->Name) ?>" loading="lazy">
                <?php endif; ?>
                <div class="project-card__body">
                    <span class="num project-card__num"><?= Ui::num($index + 1) ?></span>
                    <h3 class="project-card__title"><?= Html::encode($project->Name) ?></h3>
                    <p class="project-card__text"><?= Html::encode($project->ShortDescription) ?></p>
                    <div class="project-card__arrow"><?= Ui::arrow() ?></div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
    <div class="section__more"><?= Ui::linkArrow($block->LinkText ?: 'Все проекты', $block->LinkUrl ?: '/projects') ?></div>
</section>
