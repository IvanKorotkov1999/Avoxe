<?php

/**
 * Request section with the lead form. Shared by most pages.
 *
 * @var yii\web\View $this
 * @var object $block      heading texts (Label, Title, Text)
 * @var array $form        props of the lead-form island (formType, title, serviceId...)
 */

use app\helpers\Ui;
use yii\helpers\Html;
use yii\helpers\Json;

$request = Yii::$app->request;
$props = array_merge([
    'formType' => 'Estimate',
    'directions' => $this->params['directions'] ?? [],
    'csrfParam' => $request->csrfParam,
    'csrfToken' => $request->getCsrfToken(),
    'policyUrl' => '/privacy',
], $form ?? []);
$phone = Yii::$app->settings->get('Phone');
?>
<section class="section section--alt lead-section" id="lead">
    <div class="split split--wide">
        <div class="heading" data-reveal>
            <p class="eyebrow"><?= Html::encode($block->Label) ?></p>
            <h2 class="h2 h2--72"><?= Ui::lines($block->Title) ?></h2>
            <p class="text lead-section__text"><?= Ui::lines($block->Text) ?></p>
        </div>
        <div data-reveal data-island="lead-form" data-props="<?= Html::encode(Json::encode($props)) ?>">
            <noscript>
                <p class="text">Для отправки заявки включите JavaScript или позвоните нам:
                    <a href="<?= Ui::phoneHref($phone) ?>"><?= Html::encode($phone) ?></a>.</p>
            </noscript>
        </div>
    </div>
</section>
