<?php

/**
 * @var yii\web\View $this
 * @var app\modules\page\models\Page $page
 * @var array<string, string> $values Label, Title, Text of the section heading
 * @var array<int, array<string, string>> $items
 * @var bool $isOwn the page has its own saved questions
 */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Вопросы: ' . $page->Name;

$itemHtml = static function (int|string $index, array $item): string {
    return '<div class="item"><div class="item__fields">'
        . '<div style="grid-column:1/-1"><label>Вопрос</label>' . Html::textInput("B[Items][$index][Title]", (string) ($item['Title'] ?? ''), ['class' => 'input', 'maxlength' => 500]) . '</div>'
        . '<div style="grid-column:1/-1"><label>Ответ</label>' . Html::textarea("B[Items][$index][Text]", (string) ($item['Text'] ?? ''), ['class' => 'input', 'rows' => 4, 'maxlength' => 5000]) . '</div>'
        . '</div><div class="item__tools">'
        . '<button type="button" data-item="up" title="Выше">↑</button>'
        . '<button type="button" data-item="down" title="Ниже">↓</button>'
        . '<button type="button" data-item="remove" title="Убрать">×</button></div></div>';
};
?>
<div class="head">
    <div>
        <div class="crumbs"><a href="<?= Url::to(['index']) ?>">Вопросы и ответы</a> /</div>
        <h1><?= Html::encode($page->Name) ?></h1>
        <p><?= $isOwn
            ? 'У страницы свой список вопросов.'
            : 'Сейчас страница показывает общий список. После сохранения у неё будет свой список, и общий перестанет на неё влиять.' ?></p>
    </div>
    <a class="btn btn--ghost" href="/<?= Html::encode($page->Slug) ?>" target="_blank" rel="noopener">Открыть на сайте ↗</a>
</div>

<?= Html::beginForm('', 'post', ['id' => 'faq-form']) ?>
    <div class="card">
        <h2>Вопросы и ответы</h2>
        <div class="items" id="items-faq" style="margin-top:12px">
            <?php foreach ($items as $index => $item): ?>
                <?= $itemHtml($index, (array) $item) ?>
            <?php endforeach; ?>
        </div>
        <template><?= $itemHtml('new', []) ?></template>
        <button class="btn btn--ghost btn--small" type="button" data-item="add" data-target="items-faq" style="margin-top:10px">+ Добавить вопрос</button>
        <p class="hint" style="margin-top:10px">Первый вопрос на сайте раскрыт сразу. Вопрос без текста не сохраняется.</p>
    </div>

    <div class="card">
        <h2>Заголовок блока</h2>
        <div class="field"><label>Надзаголовок</label><?= Html::textInput('B[Label]', $values['Label'], ['class' => 'input']) ?></div>
        <div class="field"><label>Заголовок</label><?= Html::textarea('B[Title]', $values['Title'], ['class' => 'input', 'rows' => 2]) ?></div>
        <div class="field"><label>Текст под заголовком</label><?= Html::textarea('B[Text]', $values['Text'], ['class' => 'input', 'rows' => 3]) ?></div>
    </div>
<?= Html::endForm() ?>

<div class="actions">
    <div>
        <button class="btn" type="submit" form="faq-form">Сохранить вопросы</button>
        <a class="btn btn--ghost" href="<?= Url::to(['index']) ?>">К списку страниц</a>
    </div>
    <?php if ($isOwn): ?>
        <?= Html::beginForm('', 'post', ['data-confirm' => 'Убрать свои вопросы страницы «' . $page->Name . '» и снова показывать общий список?']) ?>
            <?= Html::hiddenInput('B[Reset]', '1') ?>
            <button class="btn btn--danger" type="submit">Вернуть общий список</button>
        <?= Html::endForm() ?>
    <?php endif; ?>
</div>
