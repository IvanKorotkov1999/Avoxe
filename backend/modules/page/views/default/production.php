<?php

/**
 * Production: what the company makes, the stages, the workshop gallery and the company history.
 *
 * @var yii\web\View $this
 * @var app\modules\page\models\Page $page
 * @var app\modules\page\models\Faq[] $faq
 */

use app\components\Content;
use app\helpers\Ui;
use yii\helpers\Html;
use yii\helpers\Json;

$hero = Content::block($page, 'Hero', [
    'Title' => "Собственное\nпроизводство",
    'Text' => "Изготавливаем мебель и интерьерные элементы, согласуя конструкцию,\nматериалы и подготовку изделия к монтажу.",
    'LinkText' => 'Заказать проект',
    'LinkUrl' => '#lead',
]);
$makes = Content::block($page, 'Makes', [
    'Label' => 'Что производим?',
    'Title' => "Уникальные изделия\nдля ваших проектов",
    'Items' => [
        ['Title' => 'Корпусная мебель', 'Text' => 'Изготавливаем изделия от тумб и шкафов до встроенных систем хранения любой сложности.', 'Photos' => "joinery-1.webp\njoinery-2.webp"],
        ['Title' => 'Акустические двери', 'Text' => 'Производим многослойные акустические двери с индексом звукоизоляции Rw 40-45 дБ.', 'Photos' => "joinery-3.webp\njoinery-4.webp"],
        ['Title' => 'Порталы и ниши', 'Text' => 'Интегрируем их в архитектуру помещения, адаптируя размеры и материалы под интерьер.', 'Photos' => "joinery-5.webp\njoinery-6.webp"],
        ['Title' => "Декоративные и\nакустические панели", 'Chip' => 'Декоративные панели', 'Text' => 'Создаем декоративные элементы, подбирая материалы, фактуры и отделку, учитывая акустические свойства.', 'Photos' => "joinery-7.webp\njoinery-8.webp"],
        ['Title' => 'Кресла-реклайнеры', 'Text' => 'Производим кресла-реклайнеры для домашних кинозалов и зон отдыха.', 'Photos' => "production-recliners-1.webp\nproduction-recliners-2.webp"],
    ],
]);
$stages = Content::block($page, 'Stages', [
    'Label' => 'Этапы производства',
    'Title' => "От документации\nдо готового изделия",
    'Items' => [
        ['Title' => 'Проработка конструкции', 'Text' => 'Уточняются размеры, соединения и требования к монтажу.'],
        ['Title' => 'Подбор материалов', 'Text' => 'Предоставляем большой выбор материалов под любые задачи.'],
        ['Title' => 'Изготовление', 'Text' => 'Детали производятся по согласованной документации.'],
        ['Title' => 'Контроль и подготовка', 'Text' => 'Изделие проверяется по всем техническим требованиям.'],
        ['Title' => 'Доставка и интеграция', 'Text' => 'Доставим ваше изделие и интегрируем в пространство.'],
    ],
]);
$gallery = Content::block($page, 'Gallery', [
    'Title' => "Фотогалерея\nнашего производства",
    'LinkText' => 'Галерея',
    'Items' => [
        ['Photos' => "production-gallery.webp\nproduction-shop.webp\nhero-production.webp"],
    ],
]);
$history = Content::block($page, 'History', [
    'Label' => 'О нас',
    'Title' => 'История компании',
    'Items' => [
        ['Title' => '2001 год', 'Text' => 'Открытие первого столярного цеха по производству корпусной мебели и элементов декора. Начало пути, основанного на мастерстве, качестве и внимании к деталям.'],
        ['Title' => '2010 год', 'Text' => 'Реализация первого кинозала «под ключ» с собственной акустической коррекцией и системой автоматизации. Компания начинает специализироваться на персональных кинозалах премиум- и люкс-класса.'],
        ['Title' => '2012 год', 'Text' => 'Международная сертификация специалистов в CEDIA — подтверждение профессиональных компетенций в сфере премиальных домашних кинотеатров и AV-систем.'],
        ['Title' => '2021 год', 'Text' => 'Открытие нового высокотехнологичного производства площадью 1200 м².'],
        ['Title' => '2024 год', 'Text' => 'Расширение производства до 2000 м² и запуск современного швейного цеха для изготовления эксклюзивной мягкой мебели и текстильных решений.'],
        ['Title' => '2025 год', 'Text' => 'Открытие собственного цеха металлообработки с ЧПУ, расширившего инженерные и производственные возможности компании.'],
        ['Title' => '2026 год', 'Text' => 'AVOXE — более 50 специалистов, собственное производство полного цикла и логистика. Компания реализует кинозалы премиум-класса от проектирования до финальной настройки систем.'],
        ['Title' => '25 лет', 'Text' => 'За 25 лет AVOXE прошла путь от столярного цеха до инжиниринговой компании, создающей персональные кинозалы под ключ.'],
    ],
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

$galleryPhotos = [];
foreach ($gallery->Items as $item) {
    $galleryPhotos = array_merge($galleryPhotos, Ui::photos($item['Photos'] ?? ''));
}
?>

<?= $this->render('@app/views/sections/page-hero', [
    'block' => $hero,
    'title' => $page->H1 ?: $hero->Title,
    'image' => 'hero-production.webp',
    'crumbs' => [['Производство AVOXE CINEMA']],
]) ?>

<?= $this->render('@app/views/sections/photo-rows', ['block' => $makes, 'anchor' => 'product', 'mod' => 'makes--production']) ?>

<?= $this->render('@app/views/sections/stages', ['block' => $stages, 'alt' => true, 'mod' => 'cycle--production']) ?>

<?php if ($galleryPhotos): ?>
    <section class="banner banner--production">
        <img class="banner__bg" src="<?= Html::encode($galleryPhotos[0]) ?>" alt="Производство AVOXE CINEMA" loading="lazy">
        <div class="banner__content" data-reveal>
            <h2 class="h2"><?= Ui::lines($gallery->Title) ?></h2>
            <button class="link-arrow makes__gallery" type="button" data-gallery="<?= Html::encode(Json::htmlEncode($galleryPhotos)) ?>">
                <span><?= Html::encode($gallery->LinkText) ?></span>
                <svg viewBox="0 0 14 14" fill="none" aria-hidden="true"><circle cx="6" cy="6" r="4.6" stroke="currentColor" stroke-width="1.2"/><path d="M9.5 9.5 13 13M4 6h4M6 4v4" stroke="currentColor" stroke-width="1.2"/></svg>
            </button>
        </div>
    </section>
<?php endif; ?>

<section class="section history">
    <div class="heading" data-reveal>
        <p class="eyebrow"><?= Html::encode($history->Label) ?></p>
        <h2 class="h2"><?= Ui::lines($history->Title) ?></h2>
    </div>
    <div class="history__body" data-reveal>
        <?php
        // The line snakes through the rows of four: along the top of each row, down the right
        // or the left side in turn, and under the last row.
        $rows = max(1, (int) ceil(count($history->Items) / 4));
        $rowHeight = 272;
        $height = $rows * $rowHeight;
        $path = 'M36 0.5H1817.5';
        for ($row = 0; $row < $rows; $row++) {
            $top = $row === 0 ? 0.5 : $row * $rowHeight;
            $bottom = $row === $rows - 1 ? $height - 0.5 : ($row + 1) * $rowHeight;
            $isLast = $row === $rows - 1;
            if ($row % 2 === 0) {
                $path .= sprintf('C1828.5 %1$s 1837.5 %2$s 1837.5 %3$sV%4$sC1837.5 %5$s 1828.5 %6$s 1817.5 %6$sH%7$s', $top, $top + 9, $top + 20, $bottom - 20, $bottom - 9, $bottom, $isLast ? 0.5 : 20.5);
            } else {
                $path .= sprintf('C9.5 %1$s 0.5 %2$s 0.5 %3$sV%4$sC0.5 %5$s 9.5 %6$s 20.5 %6$sH%7$s', $top, $top + 9, $top + 20, $bottom - 20, $bottom - 9, $bottom, $isLast ? 1837.5 : 1817.5);
            }
        }
        ?>
        <svg class="history__line" viewBox="0 0 1838 <?= $height ?>" preserveAspectRatio="none" fill="none" aria-hidden="true">
            <path d="<?= $path ?>" stroke="currentColor" vector-effect="non-scaling-stroke"/>
        </svg>
        <ol class="history__grid">
            <?php foreach ($history->Items as $item): ?>
                <li class="history__item">
                    <h3 class="history__year"><?= Html::encode($item['Title'] ?? '') ?></h3>
                    <p class="history__text"><?= Html::encode($item['Text'] ?? '') ?></p>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<?= $this->render('@app/views/sections/lead', ['block' => $lead, 'form' => ['formType' => 'Estimate']]) ?>
<?= $this->render('@app/views/sections/faq', ['block' => $faqBlock, 'items' => $faq]) ?>
