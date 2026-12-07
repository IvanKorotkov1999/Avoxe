<?php

/**
 * @var yii\web\View $this
 * @var app\modules\page\models\Page[] $pages
 */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Страницы';
?>
<div class="head"><div><h1>Страницы</h1><p>Тексты блоков и SEO-поля каждой страницы сайта.</p></div></div>

<div class="card card--flush">
    <table>
        <thead><tr><th>Страница</th><th>Адрес</th><th>SEO-заголовок</th><th>Опубликована</th></tr></thead>
        <tbody>
        <?php foreach ($pages as $page): ?>
            <tr>
                <td><a href="<?= Url::to(['update', 'id' => $page->Id]) ?>"><?= Html::encode($page->Name) ?></a></td>
                <td class="muted">/<?= Html::encode($page->Slug) ?></td>
                <td class="muted"><?= Html::encode(mb_strimwidth((string) $page->SeoTitle, 0, 70, '…')) ?></td>
                <td><?= $page->IsPublished ? '<span class="yes">Да</span>' : '<span class="no">Нет</span>' ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
