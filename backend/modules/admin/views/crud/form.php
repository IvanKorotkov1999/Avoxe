<?php

/**
 * @var yii\web\View $this
 * @var string $title
 * @var yii\db\ActiveRecord $model
 * @var bool $isNew
 * @var array $fields
 * @var array $errors
 * @var bool $canDelete
 * @var string $recordName
 * @var string|null $extraView
 * @var string|null $publicUrl
 */

use app\modules\admin\components\Form;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = $recordName;
$posted = Yii::$app->request->isPost ? (array) Yii::$app->request->post('F', []) : [];
?>
<div class="head">
    <div>
        <div class="crumbs"><a href="<?= Url::to(['index']) ?>"><?= Html::encode($title) ?></a> /</div>
        <h1><?= Html::encode(mb_strimwidth($recordName, 0, 90, '…')) ?></h1>
    </div>
    <?php if ($publicUrl): ?><a class="btn btn--ghost" href="<?= Html::encode($publicUrl) ?>" target="_blank" rel="noopener">Открыть на сайте ↗</a><?php endif; ?>
</div>

<?= Html::beginForm('', 'post', ['enctype' => 'multipart/form-data', 'id' => 'record-form']) ?>
    <div class="card">
        <div class="form">
            <?php foreach ($fields as $attribute => $def): ?>
                <?php
                $type = $def['type'] ?? 'text';
                $value = $model->hasAttribute($attribute) ? $model->$attribute : ($def['value'] ?? null);
                // After a failed save show what the editor typed, not what is stored.
                if ($errors && isset($posted[$attribute]) && is_string($posted[$attribute]) && !in_array($type, ['image', 'password'], true)) {
                    $value = $posted[$attribute];
                }
                ?>
                <?= Form::field($attribute, $def, $value, $errors[$attribute] ?? null) ?>
            <?php endforeach; ?>
        </div>
    </div>
    <?php if ($extraView): ?><?= $this->render($extraView, ['model' => $model]) ?><?php endif; ?>
<?= Html::endForm() ?>

<div class="actions">
    <div>
        <button class="btn" type="submit" form="record-form">Сохранить</button>
        <a class="btn btn--ghost" href="<?= Url::to(['index']) ?>">К списку</a>
    </div>
    <?php if ($canDelete): ?>
        <?= Html::beginForm(['delete', 'id' => $model->Id], 'post', ['data-confirm' => 'Удалить запись? Восстановить её будет нельзя.']) ?>
            <button class="btn btn--danger" type="submit">Удалить</button>
        <?= Html::endForm() ?>
    <?php endif; ?>
</div>
