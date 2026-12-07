<?php

/**
 * Floating messenger widget, cookie notice and analytics counters.
 *
 * @var yii\web\View $this
 */

use app\helpers\Ui;
use yii\helpers\Html;
use yii\helpers\Json;

$settings = Yii::$app->settings;
$messengers = array_filter([
    ['telegram', 'Telegram', $settings->get('TelegramUrl')],
    ['max', 'Max', $settings->get('MaxUrl')],
    ['whatsapp', 'WhatsApp', $settings->get('WhatsAppUrl')],
], static fn ($item) => $item[2] !== '' && $item[2] !== '#');
$metrikaId = preg_replace('/\D/', '', $settings->get('YandexMetrikaId'));
$analyticsId = preg_replace('/[^\w\-]/', '', $settings->get('GoogleAnalyticsId'));
?>
<?php if ($messengers): ?>
<div class="messenger" data-messenger>
    <ul class="messenger__list" id="messenger-list">
        <?php foreach ($messengers as [$code, $label, $url]): ?>
            <li>
                <a class="messenger__link messenger__link--<?= $code ?>" href="<?= Html::encode($url) ?>" target="_blank" rel="noopener" data-goal="messenger_<?= $code ?>">
                    <span><?= $label ?></span>
                    <?= Ui::icon($code) ?>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
    <button class="messenger__toggle" type="button" aria-expanded="false" aria-controls="messenger-list" aria-label="Написать в мессенджер">
        <?= Ui::icon('chat') ?>
        <span class="messenger__close" aria-hidden="true">×</span>
    </button>
</div>
<?php endif; ?>

<div class="cookie" data-cookie hidden role="region" aria-label="Уведомление о cookie">
    <p class="cookie__text">Мы используем файлы cookie, чтобы сайт работал корректно и становился удобнее.
        Продолжая пользоваться сайтом, вы соглашаетесь с <a href="/privacy">политикой конфиденциальности</a>.</p>
    <button class="btn btn--solid cookie__accept" type="button" data-cookie-accept><span>Принять</span></button>
</div>

<?php if ($metrikaId !== '' || $analyticsId !== ''): ?>
<script type="application/json" id="analytics-config"><?= Json::htmlEncode(array_filter([
    'metrika' => $metrikaId,
    'ga' => $analyticsId,
])) ?></script>
<?php endif; ?>
