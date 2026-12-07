<?php

/**
 * Temporary view for pages whose template is not laid out yet.
 *
 * @var yii\web\View $this
 * @var app\modules\page\models\Page $page
 */

use app\helpers\Ui;
use yii\helpers\Html;
?>
<section class="section" style="min-height: 60vh; display: grid; align-content: center;">
    <div class="heading">
        <p class="eyebrow">AVOXE CINEMA</p>
        <h1 class="h2"><?= Html::encode($page->H1 ?: $page->Name) ?></h1>
        <p class="text">Страница готовится к публикации.</p>
    </div>
    <div style="margin-top: 40px"><?= Ui::linkArrow('На главную', '/') ?></div>
</section>
