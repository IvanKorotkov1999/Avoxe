<?php

/**
 * @var yii\web\View $this
 * @var int $code
 */

use app\helpers\Ui;
?>
<section class="section" style="min-height: 60vh; display: grid; align-content: center;">
    <div class="heading">
        <p class="eyebrow">Ошибка <?= (int) $code ?></p>
        <h1 class="h2"><?= $code === 404 ? 'Страница не найдена' : 'Что-то пошло не так' ?></h1>
        <p class="text"><?= $code === 404 ? 'Возможно, адрес изменился или страница была удалена.' : 'Попробуйте обновить страницу чуть позже.' ?></p>
    </div>
    <div style="margin-top: 40px"><?= Ui::linkArrow('На главную', '/') ?></div>
</section>
