<?php

/**
 * @var yii\web\View $this
 * @var string $content
 */

use yii\helpers\Html;

?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title ?: 'Вход') ?> — AVOXE CINEMA</title>
    <?= $this->render('_styles') ?>
</head>
<body>
<div class="guest"><?= $content ?></div>
</body>
</html>
