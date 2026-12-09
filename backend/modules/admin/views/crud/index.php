<?php

/**
 * @var yii\web\View $this
 * @var string $title
 * @var array $columns
 * @var yii\db\ActiveRecord[] $rows
 * @var yii\data\Pagination $pagination
 * @var array $fields
 * @var bool $canCreate
 * @var callable $name
 */

use app\modules\media\models\Media;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = $title;

$mediaIds = [];
foreach ($rows as $row) {
    foreach ($columns as $attribute => $_) {
        if (($fields[$attribute]['type'] ?? '') === 'image' && $row->$attribute) {
            $mediaIds[] = $row->$attribute;
        }
    }
}
$media = $mediaIds ? Media::find()->where(['Id' => $mediaIds])->indexBy('Id')->all() : [];
$linked = false;
?>
<div class="head">
    <div><h1><?= Html::encode($title) ?></h1><p>Всего: <?= $pagination->totalCount ?></p></div>
    <?php if ($canCreate): ?><a class="btn" href="<?= Url::to(['create']) ?>">+ Добавить</a><?php endif; ?>
</div>

<div class="card card--flush">
    <table>
        <thead><tr><?php foreach ($columns as $label): ?><th><?= Html::encode($label) ?></th><?php endforeach; ?></tr></thead>
        <tbody>
        <?php foreach ($rows as $row): ?>
            <?php $linked = false; ?>
            <tr>
                <?php foreach ($columns as $attribute => $_): ?>
                    <?php
                    $type = $fields[$attribute]['type'] ?? 'text';
                    $value = $row->$attribute;
                    $label = ' data-label="' . Html::encode($columns[$attribute]) . '"';
                    ?>
                    <?php if ($type === 'image'): ?>
                        <td class="thumb"><?php if (isset($media[$value])): ?><img src="<?= Html::encode($media[$value]->getUrl()) ?>" alt="" loading="lazy"><?php endif; ?></td>
                    <?php elseif ($type === 'bool'): ?>
                        <td<?= $label ?>><?= $value ? '<span class="yes">Да</span>' : '<span class="no">Нет</span>' ?></td>
                    <?php elseif ($type === 'select'): ?>
                        <td<?= $label ?>><?= Html::encode($fields[$attribute]['options'][$value] ?? $value) ?></td>
                    <?php elseif (!$linked && $type !== 'number'): ?>
                        <?php $linked = true; ?>
                        <td class="main-cell"><a href="<?= Url::to(['update', 'id' => $row->Id]) ?>"><?= Html::encode(mb_strimwidth((string) $value, 0, 110, '…') ?: $name($row)) ?></a></td>
                    <?php else: ?>
                        <td<?= $label ?> class="<?= $type === 'number' ? 'muted' : '' ?>"><?= Html::encode(mb_strimwidth((string) $value, 0, 80, '…')) ?></td>
                    <?php endif; ?>
                <?php endforeach; ?>
            </tr>
        <?php endforeach; ?>
        <?php if (!$rows): ?><tr><td colspan="<?= count($columns) ?>" class="muted">Записей пока нет.</td></tr><?php endif; ?>
        </tbody>
    </table>
</div>
<?= $this->render('../_pager', ['pagination' => $pagination]) ?>
