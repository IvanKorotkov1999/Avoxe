<?php

/**
 * Error page. For a missing page it offers the key sections of the site.
 *
 * @var yii\web\View $this
 * @var int $code
 */

use yii\helpers\Html;

$missing = $code === 404;
$links = [
    ['Проекты', 'Реализованные пространства', '/projects'],
    ['Услуги', 'Направления работ', '/services'],
    ['Мебель', 'Каталог моделей', '/catalog'],
    ['Контакты', 'Связаться с командой', '/contacts'],
];
?>
<section class="section not-found">
    <p class="not-found__code" aria-hidden="true"><?= (int) $code ?></p>
    <p class="not-found__label"><?= $missing ? 'Страница не найдена' : 'Ошибка' ?></p>
    <h1 class="not-found__title"><?= $missing ? 'Кажется, этой страницы не существует' : 'Что-то пошло не так' ?></h1>
    <p class="not-found__text"><?= $missing
        ? 'Такой страницы нет или адрес изменился. Можно продолжить с ключевых разделов AVOXE CINEMA.'
        : 'Попробуйте обновить страницу чуть позже или перейдите в один из разделов AVOXE CINEMA.' ?></p>
    <ul class="not-found__links">
        <?php foreach ($links as $index => [$title, $note, $url]): ?>
            <li>
                <a class="not-found__link" href="<?= $url ?>">
                    <span class="not-found__num"><?= sprintf('%02d', $index + 1) ?></span>
                    <span class="not-found__name"><?= Html::encode($title) ?></span>
                    <span class="not-found__note"><?= Html::encode($note) ?></span>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
</section>
