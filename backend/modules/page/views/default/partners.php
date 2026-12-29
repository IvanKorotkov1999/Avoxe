<?php

/**
 * Partnership: for architects and interior designers.
 *
 * @var yii\web\View $this
 * @var app\modules\page\models\Page $page
 * @var app\modules\page\models\Faq[] $faq
 */

use app\components\Content;
use app\helpers\Ui;
use yii\helpers\Html;

$hero = Content::block($page, 'Hero', [
    'Title' => "Архитекторам\nи дизайнерам",
    'Text' => 'Берём на себя техническую проработку, акустику, инженерные решения, комплектацию и строительство. Вы сохраняете контроль над эстетикой проекта, мы отвечаем за технический результат.',
    'LinkText' => 'Стать партнёром',
    'LinkUrl' => '#lead',
]);
$stages = Content::block($page, 'Stages', [
    'Label' => 'Сотрудничество',
    'Title' => "Понятные точки\nвзаимодействия",
    'Text' => "Формат работы зависит от стадии проекта и состава документации.\nНа старте фиксируются задачи и вопросы, требующие координации.",
    'Items' => [
        ['Title' => "Знакомство\nс задачей", 'Text' => 'Определяем стадию проекта и желаемый результат.'],
        ['Title' => "Анализ\nдокументации", 'Text' => 'Изучаем имеющиеся планы и исходные материалы.'],
        ['Title' => "Подготовка\nрешений", 'Text' => 'Предлагаем варианты в рамках поставленной задачи.'],
        ['Title' => "Сопровождение\nреализации", 'Text' => 'Выполняем проект под ключ с соблюдением согласованных сроков.'],
    ],
]);
$services = Content::block($page, 'Services', [
    'Label' => 'Специализация',
    'Title' => "Под ключ\nили отдельные этапы",
    'LinkText' => 'Все услуги',
    'LinkUrl' => '/services',
    'Items' => [
        ['Title' => 'Домашний кинотеатр «под ключ»', 'Text' => 'Полный цикл создания домашнего кинотеатра, от проектирования до интеграции.', 'Url' => '/services/home-cinema-turnkey'],
        ['Title' => 'Проектирование и техническая документация', 'Text' => 'Прорабатываем с нуля или дорабатываем существующую документацию.', 'Url' => '/services/design'],
        ['Title' => 'Звукоизоляция помещения', 'Text' => 'Подбираем решения с учётом задач и особенностей помещения.', 'Url' => '/services/soundproofing'],
        ['Title' => 'Столярное производство', 'Text' => 'Уникальная мебель по вашему техническому заданию.', 'Url' => '/services/joinery'],
        ['Title' => 'Мебель под проект', 'Text' => 'Предлагаем мебель из каталога или изготавливаем по индивидуальному заказу.', 'Url' => '/services/recliners'],
        ['Title' => 'AV и акустическая интеграция', 'Text' => 'Согласовываем расположение компонентов с геометрией помещения и требованиями интерьера.', 'Url' => '/services/av-equipment'],
        ['Title' => 'Декоративная отделка любой сложности', 'Text' => 'На собственном производстве изготавливаем изделия под проект.', 'Url' => '/services/decorative-finishing'],
        ['Title' => 'Автоматизация домашнего пространства', 'Text' => 'Объединяем освещение, климат и мультимедиа в единую экосистему с удобным управлением.', 'Url' => '/services/smart-home'],
    ],
]);
$advantages = Content::block($page, 'Advantages', [
    'Label' => 'Преимущества',
    'Title' => 'Помогаем воплотить задуманное без потери архитектурной идеи',
    'Text' => 'Благодаря собственному производству можем изготавливать изделия по индивидуальным размерам, формам и дизайн-проектам, адаптируя их под особенности помещения и концепцию интерьера. Это позволяет реализовывать нестандартные решения без ограничений типовыми изделиями.',
    'Items' => [
        ['Title' => 'Кресла-реклайнеры для домашнего кинозала', 'Photos' => Ui::staticUrl('partners-recliners.webp')],
    ],
]);
$benefits = Content::block($page, 'Benefits', [
    'Label' => 'AVOXE CINEMA',
    'Title' => "Взаимная выгода\nи общие результаты",
    'Items' => [
        ['Title' => 'Мы с вами не конкуренты', 'Text' => "Не вмешиваемся в отношения дизайнера с заказчиком.\nСогласовываем технические изменения с автором проекта.\nСоблюдаем утверждённую концепцию интерьера.\nРаботаем как часть проектной команды."],
        ['Title' => 'Снимаем с вас сложные технические задачи', 'Text' => "В расчёте акустики помещения.\nВ конструкциях звукоизоляции.\nВ подборе акустических материалов.\nВ размещении акустических систем.\nВ вентиляции и инженерных коммуникациях.\nВ подборе AV-оборудования."],
        ['Title' => 'Ваша выгода', 'Text' => "Профессиональная техническая поддержка.\nПартнёрское вознаграждение.\nРеализация проектов под ключ.\nЭкономия времени на поиске материалов.\nОдин исполнитель без посредников."],
    ],
]);
$lead = Content::block($page, 'Lead', [
    'Label' => 'AVOXE CINEMA / Обращение',
    'Title' => "Расскажите\nо будущем кинозале",
    'Text' => 'Опишите свою идею или задачу, а мы предложим лучшие решения! При наличии, отправьте план или визуализацию, фотографию или техническое задание.',
]);
$faqBlock = Content::block($page, 'Faq', [
    'Label' => 'FAQ',
    'Title' => 'Часто задаваемые вопросы',
    'Text' => 'Ответы на вопросы о проектировании, комплектации, реализации и мебели для домашнего кинозала.',
]);

$slides = [];
foreach ($advantages->Items as $item) {
    foreach (Ui::photos($item['Photos'] ?? '') as $url) {
        $slides[] = [$url, (string) ($item['Title'] ?? '')];
    }
}
$half = (int) ceil(count($services->Items) / 2);
?>

<?= $this->render('@app/views/sections/page-hero', [
    'block' => $hero,
    'title' => $page->H1 ?: $hero->Title,
    'image' => 'hero-partners.webp',
    'position' => 'center 50%',
    'shade' => [80, 0.3],
    'crumbs' => [['Сотрудничество']],
]) ?>

<section class="section partner-flow">
    <img class="partner-flow__image" src="<?= Ui::staticUrl('services-devices.webp') ?>" alt="Проект домашнего кинотеатра на мониторе и планшете" width="1024" height="524" loading="lazy" data-reveal>
    <div class="partner-flow__body" data-reveal>
        <div class="heading">
            <p class="eyebrow"><?= Html::encode($stages->Label) ?></p>
            <h2 class="h2 h2--68"><?= Ui::lines($stages->Title) ?></h2>
            <p class="text partner-flow__text"><?= Ui::lines($stages->Text) ?></p>
        </div>
        <ol class="partner-flow__stages">
            <?php foreach ($stages->Items as $index => $item): ?>
                <li class="partner-flow__stage">
                    <span class="cycle__label">Этап <?= Ui::num($index + 1) ?></span>
                    <h3 class="feature__title"><?= Ui::lines($item['Title'] ?? '') ?></h3>
                    <p class="feature__text"><?= Html::encode($item['Text'] ?? '') ?></p>
                </li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>

<section class="section partner-services">
    <div class="heading" data-reveal>
        <p class="eyebrow"><?= Html::encode($services->Label) ?></p>
        <h2 class="h2"><?= Ui::lines($services->Title) ?></h2>
    </div>
    <ol class="partner-services__grid" style="--rows: <?= $half ?>" data-reveal>
        <?php foreach ($services->Items as $index => $item): ?>
            <li>
                <a class="partner-services__item" href="<?= Html::encode($item['Url'] ?? '/services') ?>">
                    <span class="num"><?= Ui::num($index + 1) ?></span>
                    <span>
                        <span class="feature__title"><?= Html::encode($item['Title'] ?? '') ?></span>
                        <span class="feature__text"><?= Html::encode($item['Text'] ?? '') ?></span>
                        <span class="partner-services__arrow" aria-hidden="true">↗</span>
                    </span>
                </a>
            </li>
        <?php endforeach; ?>
    </ol>
    <?php if ($services->LinkText): ?>
        <div class="section__more"><?= Ui::linkArrow($services->LinkText, $services->LinkUrl) ?></div>
    <?php endif; ?>
</section>

<section class="section partner-idea">
    <?php if ($slides): ?>
        <div class="frame partner-idea__slider" data-photo-slider data-reveal>
            <div class="partner-idea__track" data-photo-track>
                <?php foreach ($slides as [$url, $alt]): ?>
                    <img src="<?= Html::encode($url) ?>" alt="<?= Html::encode($alt) ?>" loading="lazy">
                <?php endforeach; ?>
            </div>
            <?php foreach (['prev' => 'Предыдущее фото', 'next' => 'Следующее фото'] as $dir => $label): ?>
                <button class="partner-idea__arrow partner-idea__arrow--<?= $dir ?><?= count($slides) > 1 ? '' : ' is-static' ?>" type="button" data-photo-<?= $dir ?> aria-label="<?= $label ?>"<?= count($slides) > 1 ? '' : ' tabindex="-1" aria-hidden="true"' ?>>
                    <svg viewBox="0 0 28 28" fill="none" aria-hidden="true"><path d="M28 2.634 6.258 13.928v.144L28 25.366 26.641 28 0 14.072v-.144L26.641 0 28 2.634Z" fill="currentColor"/></svg>
                </button>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
    <div class="partner-idea__body" data-reveal>
        <p class="eyebrow"><?= Html::encode($advantages->Label) ?></p>
        <h2 class="h2 h2--62"><?= Ui::lines($advantages->Title) ?></h2>
        <p class="partner-idea__text"><?= Ui::lines($advantages->Text) ?></p>
    </div>
</section>

<section class="section section--alt partner-benefits">
    <div class="heading" data-reveal>
        <p class="eyebrow"><?= Html::encode($benefits->Label) ?></p>
        <h2 class="h2"><?= Ui::lines($benefits->Title) ?></h2>
    </div>
    <ol class="partner-benefits__grid">
        <?php foreach ($benefits->Items as $index => $item): ?>
            <li class="partner-benefits__item" data-reveal style="--reveal-order: <?= $index ?>">
                <span class="cycle__label"><?= Ui::num($index + 1) ?></span>
                <h3 class="feature__title"><?= Html::encode($item['Title'] ?? '') ?></h3>
                <ul>
                    <?php foreach (preg_split('/\R+/u', trim((string) ($item['Text'] ?? ''))) ?: [] as $line): ?>
                        <?php if (trim($line) !== ''): ?><li><?= Html::encode(trim($line)) ?></li><?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            </li>
        <?php endforeach; ?>
    </ol>
</section>

<?= $this->render('@app/views/sections/lead', ['block' => $lead, 'form' => ['formType' => 'Partnership']]) ?>
<?= $this->render('@app/views/sections/faq', ['block' => $faqBlock, 'items' => $faq]) ?>
