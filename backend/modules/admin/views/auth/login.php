<?php

/**
 * @var yii\web\View $this
 * @var string $login
 * @var string|null $error
 */

use yii\helpers\Html;

$this->title = 'Вход';
?>
<div class="card">
    <h1>AVOXE CINEMA</h1>
    <p class="muted" style="margin:0">Вход в управление сайтом</p>
    <?php if ($error): ?><div class="flash flash--error" style="margin:16px 0 0"><?= Html::encode($error) ?></div><?php endif; ?>
    <?= Html::beginForm('', 'post', ['class' => 'form']) ?>
        <div class="field">
            <label for="login">Логин или e-mail</label>
            <?= Html::textInput('login', $login, ['id' => 'login', 'class' => 'input', 'autocomplete' => 'username', 'required' => true, 'autofocus' => true]) ?>
        </div>
        <div class="field">
            <label for="password">Пароль</label>
            <?= Html::passwordInput('password', '', ['id' => 'password', 'class' => 'input', 'autocomplete' => 'current-password', 'required' => true]) ?>
        </div>
        <label class="inline"><?= Html::checkbox('remember', false, ['value' => '1']) ?> Запомнить на этом устройстве</label>
        <button class="btn" type="submit" style="justify-content:center">Войти</button>
    <?= Html::endForm() ?>
</div>
