<?php

/** @var yii\web\View $this */
/** @var string $content */

use app\modules\page\controllers\SystemController;
use yii\helpers\Html;

$settings = Yii::$app->settings;
$this->registerCsrfMetaTags();
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="ru" class="no-js">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#080808">
    <meta name="format-detection" content="telephone=no">
    <?php if (!SystemController::isIndexable()): ?>
    <meta name="robots" content="noindex, nofollow">
    <?php endif; ?>
    <?php if ($code = $settings->get('YandexVerification')): ?>
    <meta name="yandex-verification" content="<?= Html::encode($code) ?>">
    <?php endif; ?>
    <?php if ($code = $settings->get('GoogleVerification')): ?>
    <meta name="google-site-verification" content="<?= Html::encode($code) ?>">
    <?php endif; ?>
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
    <?= Yii::$app->vite->tags('src/site/main.ts') ?>
</head>
<body>
<?php $this->beginBody() ?>
<?= $this->render('@app/views/partials/header') ?>
<main class="page">
<?= $content ?>
</main>
<?= $this->render('@app/views/partials/footer') ?>
<?= $this->render('@app/views/partials/widgets') ?>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
