<?php

/**
 * @var yii\web\View $this
 * @var array $filter
 * @var app\modules\lead\models\Lead[] $leads
 * @var yii\data\Pagination $pagination
 */

use app\modules\admin\controllers\LeadController;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Заявки';
?>
<div class="head">
    <div><h1>Заявки</h1><p>Найдено: <?= $pagination->totalCount ?></p></div>
    <a class="btn btn--ghost" href="<?= Url::to(['export'] + array_filter($filter)) ?>">Выгрузить в CSV</a>
</div>

<form class="filters" method="get" action="<?= Url::to(['index']) ?>">
    <div><label>Статус</label><?= Html::dropDownList('status', $filter['status'], ['' => 'Все'] + LeadController::STATUSES, ['class' => 'input']) ?></div>
    <div><label>Форма</label><?= Html::dropDownList('type', $filter['type'], ['' => 'Все'] + LeadController::FORM_TYPES, ['class' => 'input']) ?></div>
    <div><label>С даты</label><?= Html::input('date', 'from', $filter['from'], ['class' => 'input']) ?></div>
    <div><label>По дату</label><?= Html::input('date', 'to', $filter['to'], ['class' => 'input']) ?></div>
    <div><label>Имя, телефон, e-mail</label><?= Html::textInput('q', $filter['q'], ['class' => 'input']) ?></div>
    <button class="btn" type="submit">Показать</button>
    <?php if (array_filter($filter)): ?><a href="<?= Url::to(['index']) ?>">Сбросить</a><?php endif; ?>
</form>

<div class="card card--flush">
    <table>
        <thead><tr><th>№</th><th>Имя</th><th>Контакты</th><th>Форма</th><th>Источник</th><th>Статус</th><th>Дата</th></tr></thead>
        <tbody>
        <?php foreach ($leads as $lead): ?>
            <tr>
                <td class="muted" data-label="№"><?= $lead->Id ?></td>
                <td class="main-cell"><a href="<?= Url::to(['view', 'id' => $lead->Id]) ?>"><?= Html::encode($lead->Name ?: 'Без имени') ?></a>
                    <?php if ($lead->Direction): ?><div class="muted"><?= Html::encode($lead->Direction) ?></div><?php endif; ?></td>
                <td class="nowrap" data-label="Контакты"><?= Html::encode($lead->Phone) ?><?php if ($lead->Email): ?><div class="muted"><?= Html::encode($lead->Email) ?></div><?php endif; ?></td>
                <td data-label="Форма"><?= Html::encode(LeadController::FORM_TYPES[$lead->FormType] ?? $lead->FormType) ?></td>
                <td data-label="Источник"><?= Html::encode(LeadController::SOURCES[$lead->SourceType] ?? $lead->SourceType) ?>
                    <?php if ($lead->SourceName): ?><div class="muted"><?= Html::encode($lead->SourceName) ?></div><?php endif; ?></td>
                <td data-label="Статус"><span class="tag tag--<?= Html::encode($lead->Status) ?>"><?= Html::encode(LeadController::STATUSES[$lead->Status] ?? $lead->Status) ?></span></td>
                <td class="muted nowrap" data-label="Дата"><?= date('d.m.Y H:i', strtotime($lead->CreatedAt)) ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$leads): ?><tr><td colspan="7" class="muted">Заявок по этим условиям нет.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->render('../_pager', ['pagination' => $pagination]) ?>
