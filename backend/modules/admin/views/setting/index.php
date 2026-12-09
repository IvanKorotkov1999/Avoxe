<?php

/**
 * @var yii\web\View $this
 * @var array<string, app\modules\setting\models\Setting[]> $groups
 */

use app\modules\admin\controllers\SettingController;
use yii\helpers\Html;

$this->title = 'Настройки';
$long = ['FooterAbout', 'Requisites', 'MapUrl', 'Address'];
?>
<div class="head"><h1>Настройки</h1></div>

<?= Html::beginForm('', 'post') ?>
    <?php foreach ($groups as $group => $settings): ?>
        <div class="card">
            <h2><?= Html::encode(SettingController::GROUPS[$group] ?? $group) ?></h2>
            <?php if ($group === 'Notifications'): ?>
                <p class="muted" style="margin:-6px 0 14px">Каждая заявка сохраняется в разделе «Заявки» и дополнительно отправляется по этим каналам. Пустое поле — канал выключен.</p>
            <?php endif; ?>
            <div class="form">
                <?php foreach ($settings as $setting): ?>
                    <?php $id = 's-' . strtolower($setting->Key); ?>
                    <?php if (str_starts_with($setting->Key, 'Is')): ?>
                        <div class="field field--check"><label>
                            <?= Html::hiddenInput("S[{$setting->Key}]", '0') ?>
                            <?= Html::checkbox("S[{$setting->Key}]", $setting->Value === '1', ['value' => '1']) ?>
                            <span><?= Html::encode($setting->Label) ?></span>
                        </label></div>
                    <?php else: ?>
                        <div class="field<?= in_array($setting->Key, $long, true) ? ' field--wide' : '' ?>">
                            <label for="<?= $id ?>"><?= Html::encode($setting->Label ?: $setting->Key) ?></label>
                            <?= in_array($setting->Key, $long, true)
                                ? Html::textarea("S[{$setting->Key}]", (string) $setting->Value, ['id' => $id, 'class' => 'input', 'rows' => 2])
                                : Html::textInput("S[{$setting->Key}]", (string) $setting->Value, ['id' => $id, 'class' => 'input', 'autocomplete' => 'off']) ?>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>
    <div class="actions"><button class="btn" type="submit">Сохранить настройки</button></div>
<?= Html::endForm() ?>
