<?php

/**
 * Project (case) page. Temporary layout until the mockup is implemented.
 *
 * @var yii\web\View $this
 * @var app\modules\project\models\Project $project
 */

use app\helpers\Ui;
use yii\helpers\Html;
?>
<section class="section" style="min-height: 60vh; display: grid; align-content: center;">
    <div class="heading">
        <p class="eyebrow">Проекты AVOXE CINEMA</p>
        <h1 class="h2"><?= Html::encode($project->H1 ?: $project->Name) ?></h1>
        <p class="text">Страница проекта готовится к публикации.</p>
    </div>
    <div style="margin-top: 40px"><?= Ui::linkArrow('Все проекты', '/projects') ?></div>
</section>
