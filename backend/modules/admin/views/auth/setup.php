<?php

/**
 * @var yii\web\View $this
 * @var array $values
 * @var array $errors
 * @var bool $tokenRequired
 */

use yii\helpers\Html;

$this->title = 'Первый администратор';
$field = static function (string $name, string $label, string $type, string $value, array $errors, string $hint = '') {
    $input = $type === 'password'
        ? Html::passwordInput($name, '', ['id' => $name, 'class' => 'input', 'required' => true, 'autocomplete' => 'new-password'])
        : Html::input($type, $name, $value, ['id' => $name, 'class' => 'input', 'required' => $name !== 'name']);
    return '<div class="field' . (isset($errors[$name]) ? ' field--error' : '') . '"><label for="' . $name . '">' . $label . '</label>' . $input
        . ($hint ? '<p class="hint">' . $hint . '</p>' : '')
        . (isset($errors[$name]) ? '<p class="error">' . Html::encode($errors[$name]) . '</p>' : '') . '</div>';
};
?>
<div class="card">
    <h1>Первый администратор</h1>
    <p class="muted" style="margin:0">На сайте ещё нет пользователей. Создайте учётную запись владельца.</p>
    <?= Html::beginForm('', 'post', ['class' => 'form']) ?>
        <?php if ($tokenRequired): ?>
            <?= $field('token', 'Ключ установки', 'password', '', $errors, 'Значение секрета DEPLOY_TOKEN из настроек репозитория.') ?>
        <?php endif; ?>
        <?= $field('login', 'Логин', 'text', $values['login'], $errors) ?>
        <?= $field('email', 'E-mail', 'email', $values['email'], $errors) ?>
        <?= $field('name', 'Имя', 'text', $values['name'], $errors) ?>
        <?= $field('password', 'Пароль', 'password', '', $errors, 'Не короче 10 символов.') ?>
        <button class="btn" type="submit" style="justify-content:center">Создать и войти</button>
    <?= Html::endForm() ?>
</div>
