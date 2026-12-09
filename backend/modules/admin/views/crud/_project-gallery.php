<?php

/** @var app\modules\project\models\Project $model */

use app\modules\project\models\ProjectMedia;
use yii\helpers\Html;

$gallery = $model->isNewRecord ? [] : ProjectMedia::find()
    ->where(['ProjectId' => $model->Id])->with('media')->orderBy('SortOrder')->all();
?>
<div class="card">
    <h2>Галерея</h2>
    <?php if ($gallery): ?>
        <div class="gallery">
            <?php foreach ($gallery as $item): ?>
                <?php if (!$item->media) { continue; } ?>
                <figure>
                    <a href="<?= Html::encode($item->media->getUrl()) ?>" target="_blank" rel="noopener"><img src="<?= Html::encode($item->media->getUrl()) ?>" alt="" loading="lazy"></a>
                    <label class="inline" style="margin:0 0 4px">Порядок <?= Html::input('number', "GalleryOrder[{$item->Id}]", $item->SortOrder, ['class' => 'input']) ?></label>
                    <label class="inline" style="margin:0"><?= Html::checkbox("GalleryRemove[{$item->Id}]", false, ['value' => '1']) ?> убрать</label>
                </figure>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <div class="field">
        <label for="gallery">Добавить фотографии</label>
        <?= Html::fileInput('Gallery[]', null, ['id' => 'gallery', 'multiple' => true, 'accept' => 'image/jpeg,image/png,image/webp']) ?>
        <p class="hint">JPG, PNG или WebP до 15 МБ каждая, можно выбрать несколько. Большие фото уменьшаются автоматически.</p>
    </div>
</div>
