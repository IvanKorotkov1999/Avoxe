<?php

/**
 * Text page created in the CMS: heading and free text.
 *
 * The text is plain: an empty line starts a new paragraph, a line starting with "## " is
 * a subheading, lines starting with "- " make a list.
 *
 * @var yii\web\View $this
 * @var app\modules\page\models\Page $page
 * @var string $defaultText   optional text shown until the page is edited in the CMS
 */

use app\components\Content;
use app\helpers\Ui;
use yii\helpers\Html;

$content = Content::block($page, 'Content', ['Label' => 'AVOXE CINEMA', 'Text' => $defaultText ?? '']);

$html = Ui::prose($content->Text);
?>
<section class="section text-page">
    <nav class="crumbs" aria-label="Хлебные крошки">
        <ol>
            <li><a href="/">Главная</a></li>
            <li><span aria-current="page"><?= Html::encode($page->Name) ?></span></li>
        </ol>
    </nav>
    <div class="heading">
        <p class="eyebrow"><?= Html::encode($content->Label) ?></p>
        <h1 class="h2"><?= Html::encode($page->H1 ?: $page->Name) ?></h1>
    </div>
    <div class="prose"><?= $html ?: '<p>Страница готовится к публикации.</p>' ?></div>
</section>
