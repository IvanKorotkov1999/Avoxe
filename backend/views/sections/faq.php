<?php

/**
 * FAQ section. Answers are rendered into the HTML for search engines.
 *
 * @var yii\web\View $this
 * @var object $block                          heading texts
 * @var app\modules\page\models\Faq[] $items
 */

use app\helpers\Ui;
use yii\helpers\Html;
use yii\helpers\Json;

if (!$items) {
    return;
}

$schema = [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(static fn ($item) => [
        '@type' => 'Question',
        'name' => $item->Question,
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item->Answer],
    ], $items),
];
?>
<section class="section faq-section">
    <div class="split split--wide">
        <div class="heading" data-reveal>
            <p class="eyebrow"><?= Html::encode($block->Label) ?></p>
            <h2 class="h2 h2--72"><?= Ui::lines($block->Title) ?></h2>
            <p class="text faq-section__text"><?= Ui::lines($block->Text) ?></p>
        </div>
        <div class="faq" data-faq data-reveal>
            <?php foreach ($items as $index => $item): ?>
                <div class="faq__item<?= $index === 0 ? ' is-open' : '' ?>">
                    <h3>
                        <button class="faq__question" type="button" aria-expanded="<?= $index === 0 ? 'true' : 'false' ?>" aria-controls="faq-<?= $item->Id ?>">
                            <span><?= Html::encode($item->Question) ?></span>
                            <span class="faq__icon"><?= Ui::icon('add-circle') ?><?= Ui::icon('close-circle') ?></span>
                        </button>
                    </h3>
                    <div class="faq__panel" id="faq-<?= $item->Id ?>">
                        <div class="faq__answer"><p><?= Ui::lines($item->Answer) ?></p></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <script type="application/ld+json"><?= Json::htmlEncode($schema) ?></script>
</section>
