<?php

/**
 * Numeric pager of a server-side list.
 *
 * @var yii\data\Pagination $pagination
 */

use yii\helpers\Html;

$count = $pagination->pageCount;
if ($count < 2) {
    return;
}
$current = $pagination->page;
$chevron = static fn (string $path) => '<svg viewBox="0 0 9 14" fill="none" aria-hidden="true"><path d="' . $path . '" stroke="currentColor" stroke-width="1.2"/></svg>';
$arrow = static function (string $label, int $target, string $path) use ($pagination, $count, $chevron) {
    $options = ['aria-label' => $label];
    if ($target < 0 || $target >= $count) {
        return Html::tag('button', $chevron($path), $options + ['type' => 'button', 'disabled' => true]);
    }
    return Html::a($chevron($path), $pagination->createUrl($target), $options);
};
?>
<nav class="pager" aria-label="Страницы">
    <?= $arrow('Предыдущая страница', $current - 1, 'M8 1 2 7l6 6') ?>
    <?php for ($index = 0; $index < $count; $index++): ?>
        <?= Html::a((string) ($index + 1), $pagination->createUrl($index), $index === $current ? ['aria-current' => 'page'] : []) ?>
    <?php endfor; ?>
    <?= $arrow('Следующая страница', $current + 1, 'M1 1l6 6-6 6') ?>
</nav>
