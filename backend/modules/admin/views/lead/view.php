<?php

/**
 * @var yii\web\View $this
 * @var app\modules\lead\models\Lead $lead
 */

use app\modules\admin\controllers\LeadController;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Заявка № ' . $lead->Id;
$rows = [
    'Имя' => $lead->Name, 'Телефон' => $lead->Phone, 'E-mail' => $lead->Email, 'Компания' => $lead->Company,
    'Направление' => $lead->Direction, 'Сообщение' => $lead->Message,
    'Желаемое время визита' => $lead->VisitAt ? date('d.m.Y H:i', strtotime($lead->VisitAt)) : '',
];
$source = [
    'Форма' => LeadController::FORM_TYPES[$lead->FormType] ?? $lead->FormType,
    'Страница' => trim($lead->PageTitle . "\n" . $lead->PageUrl),
    'Источник' => trim((LeadController::SOURCES[$lead->SourceType] ?? $lead->SourceType) . ' ' . $lead->SourceName),
    'utm_source' => $lead->UtmSource, 'utm_medium' => $lead->UtmMedium, 'utm_campaign' => $lead->UtmCampaign,
    'utm_term' => $lead->UtmTerm, 'utm_content' => $lead->UtmContent, 'Реферер' => $lead->Referrer,
    'IP-адрес' => $lead->Ip,
    'Согласие на обработку данных' => $lead->IsConsentGiven ? 'получено' : 'нет',
];
$list = static function (array $rows): string {
    $html = '';
    foreach (array_filter($rows, static fn ($v) => (string) $v !== '') as $label => $value) {
        $html .= '<dt>' . Html::encode($label) . '</dt><dd>' . Html::encode($value) . '</dd>';
    }
    return '<dl class="dl">' . $html . '</dl>';
};
?>
<div class="head">
    <div>
        <div class="crumbs"><a href="<?= Url::to(['index']) ?>">Заявки</a> /</div>
        <h1>Заявка № <?= $lead->Id ?> <span class="tag tag--<?= Html::encode($lead->Status) ?>"><?= Html::encode(LeadController::STATUSES[$lead->Status] ?? $lead->Status) ?></span></h1>
        <p><?= date('d.m.Y H:i', strtotime($lead->CreatedAt)) ?></p>
    </div>
</div>

<div class="card"><h2>Клиент</h2><?= $list($rows) ?>
    <?php if ($lead->files): ?>
        <h2 style="margin-top:20px">Файлы</h2>
        <?php foreach ($lead->files as $file): ?>
            <div><a href="<?= Url::to(['file', 'id' => $file->Id]) ?>"><?= Html::encode($file->OriginalName) ?></a>
                <span class="muted"><?= round($file->Size / 1024 / 1024, 1) ?> МБ</span></div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<div class="card">
    <h2>Работа с заявкой</h2>
    <?= Html::beginForm('', 'post', ['class' => 'form']) ?>
        <div class="field">
            <label for="status">Статус</label>
            <?= Html::dropDownList('Status', $lead->Status, LeadController::STATUSES, ['id' => 'status', 'class' => 'input']) ?>
        </div>
        <div class="field field--wide">
            <label for="comment">Комментарий менеджера</label>
            <?= Html::textarea('ManagerComment', (string) $lead->ManagerComment, ['id' => 'comment', 'class' => 'input', 'rows' => 4]) ?>
            <p class="hint">Виден только в управлении сайтом.</p>
        </div>
        <div><button class="btn" type="submit">Сохранить</button></div>
    <?= Html::endForm() ?>
</div>

<div class="card"><h2>Откуда пришла</h2><?= $list($source) ?></div>

<?php if (Yii::$app->user->identity->isAdmin()): ?>
    <?= Html::beginForm(['delete', 'id' => $lead->Id], 'post', ['data-confirm' => 'Удалить заявку вместе с файлами? Восстановить её будет нельзя.']) ?>
        <button class="btn btn--danger" type="submit">Удалить заявку</button>
    <?= Html::endForm() ?>
<?php endif; ?>
