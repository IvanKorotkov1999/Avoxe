<?php

/** @var yii\data\Pagination $pagination */

if ($pagination->pageCount < 2) {
    return;
}
?>
<div class="pager">
    <?php for ($i = 0; $i < $pagination->pageCount; $i++): ?>
        <?php if ($i === $pagination->page): ?>
            <span><?= $i + 1 ?></span>
        <?php else: ?>
            <a href="<?= $pagination->createUrl($i) ?>"><?= $i + 1 ?></a>
        <?php endif; ?>
    <?php endfor; ?>
</div>
