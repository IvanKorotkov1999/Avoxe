<?php

/**
 * @var yii\web\View $this
 * @var string $content
 */

use app\modules\lead\models\Lead;
use yii\helpers\Html;
use yii\helpers\Url;

$user = Yii::$app->user->identity;
$controller = Yii::$app->controller->id === 'common-faq' ? 'faq' : Yii::$app->controller->id;
$newLeads = (int) Lead::find()->where(['Status' => 'New'])->count();

$menu = [
    ['dashboard', 'Обзор', ['/admin/dashboard/index']],
    ['lead', 'Заявки', ['/admin/lead/index'], $newLeads],
    null,
    ['page', 'Страницы', ['/admin/page/index']],
    ['service', 'Услуги', ['/admin/service/index']],
    ['project', 'Проекты', ['/admin/project/index']],
    ['post', 'Блог и статьи', ['/admin/post/index']],
    ['review', 'Отзывы', ['/admin/review/index']],
    ['faq', 'Вопросы и ответы', ['/admin/faq/index']],
    ['menu', 'Меню сайта', ['/admin/menu/index']],
];
if ($user->isAdmin()) {
    $menu[] = null;
    $menu[] = ['setting', 'Настройки', ['/admin/setting/index']];
    $menu[] = ['user', 'Пользователи', ['/admin/user/index']];
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <?= Html::csrfMetaTags() ?>
    <title><?= Html::encode($this->title ?: 'Управление сайтом') ?> — AVOXE CINEMA</title>
    <?= $this->render('_styles') ?>
</head>
<body>
<div class="shell">
    <aside class="side">
        <div class="side__top">
            <div class="side__logo">AVOXE CINEMA<small>Управление сайтом</small></div>
            <button class="burger" type="button" aria-label="Меню" aria-expanded="false" aria-controls="side-menu"><span></span></button>
        </div>
        <div class="side__menu" id="side-menu">
        <nav>
            <?php foreach ($menu as $item): ?>
                <?php if ($item === null): ?>
                    <div class="sep"></div>
                <?php else: ?>
                    <a href="<?= Url::to($item[2]) ?>" class="<?= $controller === $item[0] && Yii::$app->controller->action->id !== 'password' ? 'is-active' : '' ?>">
                        <?= Html::encode($item[1]) ?>
                        <?php if (!empty($item[3])): ?><span class="badge"><?= $item[3] ?></span><?php endif; ?>
                    </a>
                <?php endif; ?>
            <?php endforeach; ?>
        </nav>
        <div class="side__foot">
            <div><?= Html::encode($user->Name ?: $user->Login) ?></div>
            <a href="<?= Url::to(['/admin/user/password']) ?>">Сменить пароль</a> ·
            <?= Html::beginForm(['/admin/auth/logout']) ?><button class="linkbtn" type="submit">Выйти</button><?= Html::endForm() ?>
            <div style="margin-top:8px"><a href="/" target="_blank" rel="noopener">Открыть сайт ↗</a></div>
        </div>
        </div>
    </aside>
    <main class="main">
        <?php foreach (Yii::$app->session->getAllFlashes(true) as $type => $messages): ?>
            <?php foreach ((array) $messages as $message): ?>
                <div class="flash<?= $type === 'error' ? ' flash--error' : '' ?>"><?= Html::encode($message) ?></div>
            <?php endforeach; ?>
        <?php endforeach; ?>
        <?= $content ?>
    </main>
</div>
<script>
document.querySelector('.burger').addEventListener('click', function () {
    var open = document.querySelector('.side').classList.toggle('is-open');
    this.setAttribute('aria-expanded', open ? 'true' : 'false');
});
document.addEventListener('submit', function (e) {
    var q = e.target.getAttribute('data-confirm');
    if (q && !confirm(q)) e.preventDefault();
});
document.addEventListener('click', function (e) {
    var photo = e.target.closest('[data-photo="remove"]');
    if (!photo) return;
    var thumb = photo.parentNode, field = thumb.closest('.photos').querySelector('textarea');
    field.value = field.value.split(/\s+/).filter(function (line) { return line && line !== thumb.getAttribute('data-line'); }).join('\n');
    thumb.remove();
});
document.addEventListener('click', function (e) {
    var b = e.target.closest('[data-item]');
    if (!b) return;
    var act = b.getAttribute('data-item');
    if (act === 'add') {
        var list = document.getElementById(b.getAttribute('data-target'));
        var tpl = list.nextElementSibling.content.firstElementChild.cloneNode(true);
        list.appendChild(tpl); renumber(list); tpl.querySelector('.input').focus(); return;
    }
    var item = b.closest('.item'), items = item.parentNode;
    if (act === 'remove') item.remove();
    if (act === 'up' && item.previousElementSibling) items.insertBefore(item, item.previousElementSibling);
    if (act === 'down' && item.nextElementSibling) items.insertBefore(item.nextElementSibling, item);
    renumber(items);
});
function renumber(list) {
    Array.prototype.forEach.call(list.children, function (item, i) {
        item.querySelectorAll('[name]').forEach(function (el) {
            el.name = el.name.replace(/\[Items\]\[[^\]]*\]/, '[Items][' + i + ']');
        });
    });
}
</script>
</body>
</html>
