<?php

/** @var yii\web\View $this */

use app\helpers\Ui;
use yii\helpers\Html;

/** @var app\modules\page\models\MenuItem[] $menu */
$menu = $this->params['footerMenu'] ?? [];
$settings = Yii::$app->settings;
$phone = $settings->get('Phone');
$email = $settings->get('Email');
$socials = [
    'telegram' => ['Telegram', $settings->get('TelegramUrl')],
    'max' => ['Max', $settings->get('MaxUrl')],
    'vk' => ['ВКонтакте', $settings->get('VkUrl')],
];
?>
<footer class="footer">
    <div class="footer__inner">
        <div class="footer__top">
            <div class="footer__brand">
                <a class="footer__logo" href="/" aria-label="AVOXE CINEMA — на главную"><?= Ui::icon('logo-footer') ?></a>
                <p class="footer__about"><?= Html::encode($settings->get('FooterAbout')) ?></p>
            </div>

            <nav aria-label="Разделы сайта">
                <p class="footer__title">Разделы</p>
                <ul class="footer__links">
                    <?php foreach ($menu as $item): ?>
                        <li><a href="<?= Html::encode($item->Url) ?>"><?= Html::encode($item->Title) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </nav>

            <div>
                <p class="footer__title">Связаться</p>
                <div class="footer__contacts">
                    <?php if ($phone !== ''): ?>
                        <a href="<?= Ui::phoneHref($phone) ?>" data-goal="phone"><?= Html::encode($phone) ?></a>
                    <?php endif; ?>
                    <?php if ($email !== ''): ?>
                        <a href="mailto:<?= Html::encode($email) ?>" data-goal="email"><?= Html::encode($email) ?></a>
                    <?php endif; ?>
                </div>
                <div class="footer__socials">
                    <?php foreach ($socials as $icon => [$label, $url]): ?>
                        <?php if ($url !== ''): ?>
                            <a href="<?= Html::encode($url) ?>" target="_blank" rel="noopener" aria-label="<?= $label ?>" data-goal="<?= $icon ?>"><?= Ui::icon($icon) ?></a>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="footer__bottom">
            <p class="footer__copy">
                © AVOXE CINEMA <?= date('Y') ?>
                <?php if ($settings->get('Requisites') !== ''): ?>
                    <br><?= Html::encode($settings->get('Requisites')) ?>
                <?php endif; ?>
            </p>
            <a class="footer__policy" href="/privacy">Политика конфиденциальности</a>
        </div>
    </div>
</footer>
