<?php

/** @var app\modules\service\models\Service $model */

use yii\helpers\Url;

?>
<?php if ($model->PageId): ?>
    <div class="card">
        <h2>Страница услуги</h2>
        <p class="muted" style="margin:0 0 12px">Тексты блоков страницы и SEO-поля редактируются в разделе «Страницы».</p>
        <a class="btn btn--ghost" href="<?= Url::to(['/admin/page/update', 'id' => $model->PageId]) ?>">Редактировать страницу</a>
    </div>
<?php endif; ?>
