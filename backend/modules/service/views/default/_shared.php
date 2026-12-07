<?php

/**
 * Blocks shared by the service pages. Returns [leadBlock, faqBlock, crumbs, formProps].
 *
 * @var app\modules\page\models\Page $page
 * @var app\modules\service\models\Service|null $service
 * @var string $crumb   last breadcrumb
 */

use app\components\Content;

return [
    Content::block($page, 'Lead', [
        'Label' => 'AVOXE CINEMA / Обращение',
        'Title' => "Расскажите о\nбудущем кинозале",
        'Text' => 'Опишите пространство и задачу. Отправьте план, визуализацию, фотографии готового помещения или техническое задание. Недостающие исходные данные уточняются по ходу обсуждения.',
    ]),
    Content::block($page, 'Faq', [
        'Label' => 'FAQ',
        'Title' => 'Часто задаваемые вопросы',
        'Text' => 'Ответы на вопросы о проектировании, комплектации, реализации и мебели для домашнего кинозала.',
    ]),
    [['Услуги AVOXE CINEMA', '/services'], [$crumb]],
    array_filter([
        'formType' => 'Service',
        'serviceId' => $service?->Id,
        'direction' => $service?->Name,
    ]),
];
