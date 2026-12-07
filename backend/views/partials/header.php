<?php

/** @var yii\web\View $this */

use app\helpers\Ui;
use yii\helpers\Html;

/** @var app\modules\page\models\MenuItem[] $menu */
$menu = $this->params['headerMenu'] ?? [];
$phone = Yii::$app->settings->get('Phone');
$current = '/' . trim(Yii::$app->request->pathInfo, '/');
$isActive = static fn (string $url): bool => $url !== '/' && ($current === $url || str_starts_with($current, $url . '/'));
?>
<header class="header">
    <div class="header__inner">
        <a class="header__logo" href="/" aria-label="AVOXE CINEMA — на главную"><?= Ui::icon('logo') ?></a>

        <nav class="header__nav" aria-label="Основное меню">
            <ul class="nav">
                <?php foreach ($menu as $item): ?>
                    <li class="nav__item<?= $item->children ? ' nav__item--parent' : '' ?>">
                        <a class="nav__link<?= $isActive($item->Url) ? ' is-active' : '' ?>" href="<?= Html::encode($item->Url) ?>"<?= $item->children ? ' aria-haspopup="true"' : '' ?>>
                            <?= Html::encode($item->Title) ?><?= $item->children ? Ui::caret() : '' ?>
                        </a>
                        <?php if ($item->children): ?>
                            <ul class="nav__sub">
                                <?php foreach ($item->children as $child): ?>
                                    <li><a class="nav__sublink" href="<?= Html::encode($child->Url) ?>"><?= Html::encode($child->Title) ?></a></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </li>
                <?php endforeach; ?>
            </ul>
        </nav>

        <?php if ($phone !== ''): ?>
            <a class="header__phone" href="<?= Ui::phoneHref($phone) ?>" aria-label="Позвонить: <?= Html::encode($phone) ?>" data-goal="phone">
                <?= Ui::icon('phone') ?><span><?= Html::encode($phone) ?></span>
            </a>
        <?php endif; ?>
        <?= Ui::button('Отправить проект', '#lead', ['class' => 'header__cta']) ?>

        <button class="header__burger" type="button" aria-label="Меню" aria-expanded="false" aria-controls="mobile-menu" data-menu-toggle>
            <span></span><span></span><span></span>
        </button>
    </div>
</header>

<div class="mobile-menu" id="mobile-menu" data-mobile-menu>
    <nav aria-label="Мобильное меню">
        <?php foreach ($menu as $item): ?>
            <?php if ($item->children): ?>
                <button class="mobile-menu__toggle" type="button" aria-expanded="false" data-submenu-toggle>
                    <?= Html::encode($item->Title) ?>
                    <svg viewBox="0 0 8 5" aria-hidden="true"><path d="M4 5 0 0h8z" fill="currentColor"/></svg>
                </button>
                <div class="mobile-menu__sub" hidden>
                    <a href="<?= Html::encode($item->Url) ?>">Все: <?= Html::encode(mb_strtolower($item->Title)) ?></a>
                    <?php foreach ($item->children as $child): ?>
                        <a href="<?= Html::encode($child->Url) ?>"><?= Html::encode($child->Title) ?></a>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <a class="mobile-menu__link" href="<?= Html::encode($item->Url) ?>"><?= Html::encode($item->Title) ?></a>
            <?php endif; ?>
        <?php endforeach; ?>
    </nav>
    <div class="mobile-menu__footer">
        <?php if ($phone !== ''): ?>
            <a class="mobile-menu__phone" href="<?= Ui::phoneHref($phone) ?>" data-goal="phone"><?= Html::encode($phone) ?></a>
        <?php endif; ?>
        <?= Ui::button('Отправить проект', '#lead') ?>
    </div>
</div>
