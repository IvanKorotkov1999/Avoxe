<?php

/**
 * Topic filter and search of the articles.
 *
 * @var yii\web\View $this
 * @var string[] $topics
 * @var string $topic
 * @var string $q
 * @var string $placeholder
 */

use yii\helpers\Html;

?>
<form class="post-filter" action="/articles" method="get" role="search" data-reveal>
    <label class="post-filter__topic">
        <span class="visually-hidden">Тема</span>
        <select name="topic" onchange="this.form.submit()">
            <option value="">Все темы</option>
            <?php foreach ($topics as $item): ?>
                <option value="<?= Html::encode($item) ?>"<?= $item === $topic ? ' selected' : '' ?>><?= Html::encode($item) ?></option>
            <?php endforeach; ?>
        </select>
    </label>
    <label class="post-filter__search">
        <span class="visually-hidden">Поиск по статьям</span>
        <svg viewBox="0 0 18 18" fill="none" aria-hidden="true"><circle cx="7.5" cy="7.5" r="5.5" stroke="currentColor" stroke-width="1.3"/><path d="m12 12 4.5 4.5" stroke="currentColor" stroke-width="1.3"/></svg>
        <input type="search" name="q" value="<?= Html::encode($q) ?>" maxlength="80" placeholder="<?= Html::encode($placeholder) ?>">
    </label>
</form>
