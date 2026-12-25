<?php

/**
 * @var yii\web\View $this
 * @var array $rows [page, isOwn, count]
 */

use app\modules\admin\controllers\FaqController;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Вопросы и ответы';
?>
<div class="head">
    <div><h1>Вопросы и ответы</h1><p>У каждой страницы свой список вопросов. Выберите страницу, чтобы добавить, изменить или убрать вопросы.</p></div>
</div>

<div class="card card--flush">
    <table>
        <thead><tr><th>Страница</th><th>Адрес</th><th>Вопросов</th><th>Список</th></tr></thead>
        <tbody>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td class="main-cell"><a href="<?= Url::to(['update', 'id' => $row['page']->Id]) ?>"><?= Html::encode($row['page']->Name) ?></a></td>
                <td class="muted" data-label="Адрес">/<?= Html::encode($row['page']->Slug) ?></td>
                <td data-label="Вопросов"><?= $row['count'] ?></td>
                <td data-label="Список"><?= $row['isOwn'] ? '<span class="yes">Свой</span>' : '<span class="muted">Общий</span>' ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="card">
    <h2>Общий список</h2>
    <p class="muted" style="margin:6px 0 14px">Его показывают страницы с пометкой «Общий» — те, для которых свои вопросы ещё не сохранены.
        Сейчас в нём вопросов: <?= FaqController::commonCount() ?>. Изменения общего списка не затрагивают страницы со своим списком.</p>
    <a class="btn btn--ghost" href="<?= Url::to(['/admin/common-faq/index']) ?>">Открыть общий список</a>
</div>
