<?php

/**
 * @var yii\web\View $this
 * @var string|null $error
 */

use yii\helpers\Html;

$this->title = 'Смена пароля';
?>
<div class="head"><h1>Смена пароля</h1></div>
<div class="card" style="max-width:460px">
    <?php if ($error): ?><div class="flash flash--error"><?= Html::encode($error) ?></div><?php endif; ?>
    <?= Html::beginForm('', 'post', ['class' => 'form', 'style' => 'grid-template-columns:1fr']) ?>
        <div class="field">
            <label for="current">Текущий пароль</label>
            <?= Html::passwordInput('current', '', ['id' => 'current', 'class' => 'input', 'required' => true, 'autocomplete' => 'current-password']) ?>
        </div>
        <div class="field">
            <label for="new">Новый пароль</label>
            <?= Html::passwordInput('new', '', ['id' => 'new', 'class' => 'input', 'required' => true, 'autocomplete' => 'new-password']) ?>
            <p class="hint">Не короче 10 символов. На других устройствах потребуется войти заново.</p>
        </div>
        <div><button class="btn" type="submit">Сменить пароль</button></div>
    <?= Html::endForm() ?>
</div>
