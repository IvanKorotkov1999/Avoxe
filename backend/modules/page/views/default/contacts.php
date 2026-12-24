<?php

/**
 * Contacts: phone, e-mail, address and messengers from the site settings, then the request form.
 *
 * @var yii\web\View $this
 * @var app\modules\page\models\Page $page
 * @var app\modules\page\models\Faq[] $faq
 */

use app\components\Content;
use app\helpers\Ui;
use yii\helpers\Html;

$settings = Yii::$app->settings;
$phone = $settings->get('Phone');
$email = $settings->get('Email');
$address = $settings->get('Address');
$socials = [
    'telegram' => ['Telegram', $settings->get('TelegramUrl')],
    'max' => ['Max', $settings->get('MaxUrl')],
    'vk' => ['ВКонтакте', $settings->get('VkUrl')],
];

$intro = Content::block($page, 'Intro', [
    'Title' => 'Будем на связи',
    'Text' => 'Свяжитесь с нами по телефону, мессенджеру, электронной почте или оставьте заявку и мы Вам перезвоним. Если у вас есть план помещения, визуализация или краткое описание задачи, подготовьте их к разговору — это поможет быстрее перейти к предметному обсуждению.',
    // Shown in the address row while no address is set in the site settings.
    'Subtitle' => 'Передаётся при обсуждении задачи',
]);
$banner = Content::block($page, 'Banner', [
    'Title' => "От документации\nдо готового изделия",
    'LinkText' => 'Отправить заявку',
    'LinkUrl' => '#lead',
]);
$lead = Content::block($page, 'Lead', [
    'Label' => 'AVOXE CINEMA / Обращение',
    'Title' => "Опишите свою\nидею или задачу",
    'Text' => 'А мы предложим лучшее решение! При наличии, отправьте план или визуализацию, фотографии или техническое задание.',
]);
$faqBlock = Content::block($page, 'Faq', [
    'Label' => 'FAQ',
    'Title' => 'Часто задаваемые вопросы',
    'Text' => 'Ответы на вопросы о проектировании, комплектации, реализации и мебели для домашнего кинозала.',
]);
?>

<section class="section contacts">
    <?= $this->render('@app/views/partials/crumbs', ['crumbs' => [['Контакты']]]) ?>
    <div class="contacts__body">
        <div class="contacts__intro" data-reveal>
            <h1 class="h2 h2--68"><?= Ui::lines($page->H1 ?: $intro->Title) ?></h1>
            <p class="contacts__text"><?= Ui::lines($intro->Text) ?></p>
            <div class="footer__socials contacts__socials">
                <?php foreach ($socials as $icon => [$label, $url]): ?>
                    <?php if ($url !== ''): ?>
                        <a href="<?= Html::encode($url) ?>" target="_blank" rel="noopener" aria-label="<?= $label ?>" data-goal="<?= $icon ?>"><?= Ui::icon($icon) ?></a>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
        <dl class="contacts__list" data-reveal>
            <?php if ($phone !== ''): ?>
                <div class="contacts__row">
                    <dt>Телефон</dt>
                    <dd><a href="<?= Ui::phoneHref($phone) ?>" data-goal="phone"><?= Html::encode($phone) ?></a></dd>
                </div>
            <?php endif; ?>
            <?php if ($email !== ''): ?>
                <div class="contacts__row">
                    <dt>Электронная почта</dt>
                    <dd><a href="mailto:<?= Html::encode($email) ?>" data-goal="email"><?= Html::encode($email) ?></a></dd>
                </div>
            <?php endif; ?>
            <div class="contacts__row">
                <dt>Адрес</dt>
                <dd><?= Html::encode($address !== '' ? $address : $intro->Subtitle) ?></dd>
            </div>
        </dl>
    </div>
</section>

<section class="banner banner--services banner--contacts">
    <img class="banner__bg" src="<?= Ui::staticUrl('services-banner.webp') ?>" alt="" width="1452" height="1083" loading="lazy">
    <div class="banner__content" data-reveal>
        <h2 class="h2"><?= Ui::lines($banner->Title) ?></h2>
        <?= Ui::button($banner->LinkText, $banner->LinkUrl, ['class' => 'btn--hero banner__cta']) ?>
    </div>
</section>

<?= $this->render('@app/views/sections/lead', ['block' => $lead, 'form' => ['formType' => 'Callback']]) ?>
<?= $this->render('@app/views/sections/faq', ['block' => $faqBlock, 'items' => $faq]) ?>
