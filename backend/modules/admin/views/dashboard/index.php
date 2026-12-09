<?php

/**
 * @var yii\web\View $this
 * @var array $byStatus
 * @var int $week
 * @var int $month
 * @var app\modules\lead\models\Lead[] $recent
 */

use app\modules\admin\controllers\LeadController;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Обзор';
?>
<div class="head"><h1>Обзор</h1></div>

<div class="stats">
    <a class="stat" href="<?= Url::to(['/admin/lead/index', 'status' => 'New']) ?>"><b><?= (int) ($byStatus['New'] ?? 0) ?></b><span>новых заявок</span></a>
    <a class="stat" href="<?= Url::to(['/admin/lead/index', 'status' => 'InProgress']) ?>"><b><?= (int) ($byStatus['InProgress'] ?? 0) ?></b><span>в работе</span></a>
    <a class="stat" href="<?= Url::to(['/admin/lead/index', 'from' => date('Y-m-d', time() - 7 * 86400)]) ?>"><b><?= $week ?></b><span>за 7 дней</span></a>
    <a class="stat" href="<?= Url::to(['/admin/lead/index', 'from' => date('Y-m-d', time() - 30 * 86400)]) ?>"><b><?= $month ?></b><span>за 30 дней</span></a>
</div>

<div class="card card--flush">
    <table>
        <thead><tr><th>Последние заявки</th><th>Телефон</th><th>Форма</th><th>Статус</th><th>Дата</th></tr></thead>
        <tbody>
        <?php foreach ($recent as $lead): ?>
            <tr>
                <td class="main-cell"><a href="<?= Url::to(['/admin/lead/view', 'id' => $lead->Id]) ?>"><?= Html::encode($lead->Name ?: 'Без имени') ?></a></td>
                <td class="nowrap" data-label="Телефон"><?= Html::encode($lead->Phone) ?></td>
                <td data-label="Форма"><?= Html::encode(LeadController::FORM_TYPES[$lead->FormType] ?? $lead->FormType) ?></td>
                <td data-label="Статус"><span class="tag tag--<?= Html::encode($lead->Status) ?>"><?= Html::encode(LeadController::STATUSES[$lead->Status] ?? $lead->Status) ?></span></td>
                <td class="muted nowrap" data-label="Дата"><?= date('d.m.Y H:i', strtotime($lead->CreatedAt)) ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$recent): ?><tr><td colspan="5" class="muted">Заявок пока нет.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
<p><a href="<?= Url::to(['/admin/lead/index']) ?>">Все заявки →</a></p>
