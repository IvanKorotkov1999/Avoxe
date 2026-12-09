<?php

/**
 * @var yii\web\View $this
 * @var array $values
 * @var array $errors
 */

use app\modules\admin\components\Form;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Новая страница';
?>
<div class="head">
    <div>
        <div class="crumbs"><a href="<?= Url::to(['index']) ?>">Страницы</a> /</div>
        <h1>Новая страница</h1>
        <p>Текстовая страница: заголовок и текст. Новая услуга создаётся в разделе <a href="<?= Url::to(['/admin/service/create']) ?>">«Услуги»</a> — у неё свой макет.</p>
    </div>
</div>

<?= Html::beginForm('', 'post') ?>
    <div class="card">
        <div class="form">
            <?= Form::field('Name', ['label' => 'Название', 'required' => true, 'max' => 190, 'wide' => true], $values['Name'], $errors['Name'] ?? null) ?>
            <?= Form::field('Slug', ['label' => 'Адрес страницы', 'max' => 190, 'placeholder' => 'o-kompanii',
                'hint' => 'Латиница, цифры и дефис. Пустое поле — составим из названия.'], $values['Slug'], $errors['Slug'] ?? null) ?>
            <?= Form::field('InMenu', ['label' => 'Добавить ссылку в шапку сайта', 'type' => 'bool'], $values['InMenu']) ?>
        </div>
    </div>
    <div class="actions">
        <div>
            <button class="btn" type="submit">Создать страницу</button>
            <a class="btn btn--ghost" href="<?= Url::to(['index']) ?>">Отмена</a>
        </div>
    </div>
<?= Html::endForm() ?>
