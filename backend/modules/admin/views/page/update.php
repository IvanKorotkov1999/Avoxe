<?php

/**
 * @var yii\web\View $this
 * @var app\modules\page\models\Page $page
 * @var array $blocks code => [values, items, itemKeys, isEdited]
 * @var array $errors
 * @var bool $canDelete
 * @var app\modules\service\models\Service|null $service
 */

use app\helpers\Ui;
use app\modules\admin\components\Form;
use app\modules\admin\controllers\PageController;
use yii\helpers\Html;
use yii\helpers\Url;

$this->title = $page->Name;

$itemHtml = static function (string $code, int|string $index, array $keys, array $item): string {
    $html = '<div class="item"><div class="item__fields">';
    foreach ($keys as $key => $label) {
        $name = "Blocks[$code][Items][$index][$key]";
        $value = (string) ($item[$key] ?? '');
        if ($key === 'Photos') {
            $thumbs = '';
            foreach (preg_split('/\s+/', trim($value)) ?: [] as $line) {
                $url = Ui::photos($line)[0] ?? null;
                if ($url !== null) {
                    $thumbs .= '<span class="photos__item" data-line="' . Html::encode($line) . '"><img src="' . Html::encode($url) . '" alt="" loading="lazy">'
                        . '<button type="button" data-photo="remove" title="Убрать фото">×</button></span>';
                }
            }
            $html .= '<div class="photos" style="grid-column:1/-1"><label>' . Html::encode($label) . '</label>'
                . Html::textarea($name, $value, ['hidden' => true])
                . '<div class="photos__list">' . $thumbs . '</div>'
                . '<input type="file" accept="image/jpeg,image/png,image/webp" multiple name="' . Html::encode("Blocks[$code][Items][$index][Upload][]") . '">'
                . '<p class="hint">На сайте видны два фото сразу, остальные листаются стрелкой и открываются в галерее. Новые фото добавятся после сохранения.</p></div>';
            continue;
        }
        $html .= '<div><label>' . Html::encode($label) . '</label>' . ($key === 'Text'
            ? Html::textarea($name, $value, ['class' => 'input', 'rows' => 2])
            : Html::textInput($name, $value, ['class' => 'input'])) . '</div>';
    }
    return $html . '</div><div class="item__tools">'
        . '<button type="button" data-item="up" title="Выше">↑</button>'
        . '<button type="button" data-item="down" title="Ниже">↓</button>'
        . '<button type="button" data-item="remove" title="Убрать">×</button></div></div>';
};
?>
<div class="head">
    <div>
        <div class="crumbs"><a href="<?= Url::to(['index']) ?>">Страницы</a> /</div>
        <h1><?= Html::encode($page->Name) ?></h1>
    </div>
    <a class="btn btn--ghost" href="/<?= Html::encode($page->Slug) ?>" target="_blank" rel="noopener">Открыть на сайте ↗</a>
</div>

<?= Html::beginForm('', 'post', ['enctype' => 'multipart/form-data', 'id' => 'page-form']) ?>
    <div class="card">
        <h2>Страница и SEO</h2>
        <div class="form">
            <?= Form::field('Name', ['label' => 'Название', 'required' => true, 'max' => 190, 'hint' => 'Используется в управлении сайтом и как запасной заголовок.'], $page->Name, $errors['Name'] ?? null) ?>
            <?= Form::field('H1', ['label' => 'Заголовок H1', 'max' => 255], $page->H1, $errors['H1'] ?? null) ?>
            <?= Form::field('SeoTitle', ['label' => 'SEO: заголовок (title)', 'max' => 255, 'wide' => true, 'hint' => 'Рекомендуется до 60–70 символов.'], $page->SeoTitle, $errors['SeoTitle'] ?? null) ?>
            <?= Form::field('SeoDescription', ['label' => 'SEO: описание (description)', 'type' => 'textarea', 'rows' => 3, 'max' => 500, 'wide' => true, 'hint' => 'Рекомендуется до 160 символов.'], $page->SeoDescription, $errors['SeoDescription'] ?? null) ?>
            <?= Form::field('OgImageId', ['label' => 'Картинка для соцсетей и мессенджеров', 'type' => 'image', 'hint' => 'Показывается, когда ссылкой на страницу делятся. Лучше 1200×630.'], $page->OgImageId, $errors['OgImageId'] ?? null) ?>
            <?php if ($canDelete): ?>
                <?= Form::field('Slug', ['label' => 'Адрес страницы', 'max' => 190,
                    'hint' => 'Ссылки в меню обновятся сами. Старый адрес перестанет открываться.'], $page->Slug, $errors['Slug'] ?? null) ?>
            <?php endif; ?>
            <?php if ($page->Slug !== ''): ?>
                <?= Form::field('IsPublished', ['label' => 'Страница опубликована', 'type' => 'bool'], $page->IsPublished) ?>
            <?php endif; ?>
        </div>
    </div>

    <h2 style="margin-top:26px">Блоки страницы</h2>
    <?php if (!empty($errors['Blocks'])): ?>
        <div class="card" style="color:#b42318">Фото не загружено — <?= Html::encode($errors['Blocks']) ?></div>
    <?php endif; ?>
    <?php if (!$blocks): ?>
        <div class="card muted">
            <?= $page->IsPublished
                ? 'У этой страницы пока нет редактируемых блоков: она ещё не свёрстана или целиком собирается из других разделов.'
                : 'Страница снята с публикации. Опубликуйте её, чтобы редактировать блоки.' ?>
        </div>
    <?php endif; ?>

    <?php foreach ($blocks as $code => $block): ?>
        <?php $summary = trim(preg_replace('/\s+/u', ' ', (string) ($block['values']['Title'] ?? $block['values']['Label'] ?? ''))); ?>
        <details class="block"<?= count($blocks) === 1 ? ' open' : '' ?>>
            <summary><?= Html::encode(PageController::BLOCK_NAMES[$code] ?? $code) ?> <small><?= Html::encode($summary) ?></small>
                <?php if ($block['isEdited']): ?><span class="tag">изменён</span><?php endif; ?></summary>
            <div class="block__body">
                <?php foreach ($block['values'] as $field => $value): ?>
                    <div class="field">
                        <label><?= Html::encode(PageController::BLOCK_FIELDS[$field]) ?></label>
                        <?php if (in_array($field, ['Label', 'LinkText', 'LinkUrl'], true)): ?>
                            <?= Html::textInput("Blocks[$code][$field]", $value, ['class' => 'input']) ?>
                        <?php else: ?>
                            <?= Html::textarea("Blocks[$code][$field]", $value, ['class' => 'input', 'rows' => $field === 'Text' ? ($code === 'Content' ? 18 : 4) : 2]) ?>
                            <?php if ($code === 'Content' && $field === 'Text'): ?>
                                <p class="hint">Пустая строка — новый абзац. Строка, начинающаяся с «## », — подзаголовок; строки с «- » — список.</p>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>

                <?php if ($block['itemKeys']): ?>
                    <div>
                        <label style="font-weight:500;display:block;margin-bottom:6px">Элементы списка</label>
                        <div class="items" id="items-<?= Html::encode($code) ?>">
                            <?php foreach ($block['items'] as $index => $item): ?>
                                <?= $itemHtml($code, $index, $block['itemKeys'], (array) $item) ?>
                            <?php endforeach; ?>
                        </div>
                        <template><?= $itemHtml($code, 'new', $block['itemKeys'], []) ?></template>
                        <button class="btn btn--ghost btn--small" type="button" data-item="add" data-target="items-<?= Html::encode($code) ?>" style="margin-top:10px">+ Добавить элемент</button>
                    </div>
                <?php endif; ?>

                <?php if ($block['isEdited']): ?>
                    <label class="inline"><?= Html::checkbox("Blocks[$code][Reset]", false, ['value' => '1']) ?> Вернуть исходные тексты блока при сохранении</label>
                <?php endif; ?>
            </div>
        </details>
    <?php endforeach; ?>

    <p class="hint">Перенос строки в заголовке переносит его и на сайте.</p>
<?= Html::endForm() ?>

<div class="actions">
    <div>
        <button class="btn" type="submit" form="page-form">Сохранить страницу</button>
        <a class="btn btn--ghost" href="<?= Url::to(['index']) ?>">К списку</a>
    </div>
    <?php if ($service): ?>
        <a class="btn btn--ghost" href="<?= Url::to(['/admin/service/update', 'id' => $service->Id]) ?>">Карточка услуги</a>
    <?php elseif ($canDelete): ?>
        <?= Html::beginForm(['delete', 'id' => $page->Id], 'post', ['data-confirm' => 'Удалить страницу «' . $page->Name . '» вместе с её текстами и ссылками в меню? Восстановить её будет нельзя.']) ?>
            <button class="btn btn--danger" type="submit">Удалить страницу</button>
        <?= Html::endForm() ?>
    <?php endif; ?>
</div>
