<?php

/**
 * FAQ section. Answers are rendered into the HTML for search engines.
 *
 * Every page has its own questions, edited in the block of the page. Until they are saved
 * there, the page shows the shared list from the "Questions and answers" section of the CMS.
 *
 * @var yii\web\View $this
 * @var object $block                          heading texts and the questions of the page
 * @var app\modules\page\models\Faq[] $items  the shared list
 */

use app\components\Content;
use app\helpers\Ui;
use yii\helpers\Html;
use yii\helpers\Json;

$items = Content::items($block, array_map(
    static fn ($item) => ['Title' => (string) $item->Question, 'Text' => (string) $item->Answer],
    $items
));
$items = array_values(array_filter($items, static fn ($item) => trim((string) ($item['Title'] ?? '')) !== ''));
if (!$items) {
    return;
}

$schema = [
    '@context' => 'https://schema.org',
    '@type' => 'FAQPage',
    'mainEntity' => array_map(static fn ($item) => [
        '@type' => 'Question',
        'name' => $item['Title'],
        'acceptedAnswer' => ['@type' => 'Answer', 'text' => ($item['Text'] ?? '')],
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
                        <button class="faq__question" type="button" aria-expanded="<?= $index === 0 ? 'true' : 'false' ?>" aria-controls="faq-<?= $index + 1 ?>">
                            <span><?= Html::encode($item['Title']) ?></span>
                            <span class="faq__icon"><?= Ui::icon('add-circle') ?><?= Ui::icon('close-circle') ?></span>
                        </button>
                    </h3>
                    <div class="faq__panel" id="faq-<?= $index + 1 ?>">
                        <div class="faq__answer"><p><?= Ui::lines(($item['Text'] ?? '')) ?></p></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <script type="application/ld+json"><?= Json::htmlEncode($schema) ?></script>
</section>
