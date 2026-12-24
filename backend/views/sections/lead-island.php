<?php

/**
 * The lead form on its own, for pages that place it outside the shared request section.
 *
 * @var yii\web\View $this
 * @var array $form   props of the lead-form island (formType, title...)
 */

use app\helpers\Ui;
use yii\helpers\Html;
use yii\helpers\Json;

$request = Yii::$app->request;
$props = array_merge([
    'formType' => 'Feedback',
    'directions' => $this->params['directions'] ?? [],
    'csrfParam' => $request->csrfParam,
    'csrfToken' => $request->getCsrfToken(),
    'policyUrl' => '/privacy',
], $form ?? []);
$phone = Yii::$app->settings->get('Phone');
?>
<div id="lead" data-island="lead-form" data-props="<?= Html::encode(Json::encode($props)) ?>">
    <noscript>
        <p class="text">Для отправки заявки включите JavaScript или позвоните нам:
            <a href="<?= Ui::phoneHref($phone) ?>"><?= Html::encode($phone) ?></a>.</p>
    </noscript>
</div>
