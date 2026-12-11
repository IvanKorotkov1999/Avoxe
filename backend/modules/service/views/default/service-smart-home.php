<?php

/**
 * Service: automation and smart home.
 *
 * @var yii\web\View $this
 * @var app\modules\page\models\Page $page
 * @var app\modules\service\models\Service|null $service
 * @var app\modules\project\models\Project[] $projects
 * @var app\modules\page\models\Faq[] $faq
 */

use app\components\Content;

$crumb = 'Автоматизация и умный дом';
[$leadBlock, $faqBlock, $crumbs, $form] = require __DIR__ . '/_shared.php';
$lead = Content::block($page, 'Lead', [
    'Title' => "Подберём систему\nпод пространство",
    'Text' => 'Опишите свою идею или задачу, а мы предложим лучшие решения! При наличии, отправьте план или визуализацию, фотографию или техническое задание.',
]);
$leadBlock->Title = $lead->Title;
$leadBlock->Text = $lead->Text;

$hero = Content::block($page, 'Hero', [
    'Title' => "Автоматизация\nи умный дом",
    'Text' => "Объединяем совместимые устройства в понятные сценарии управления\nкинозалом и окружающей средой.",
    'LinkText' => 'Заказать проект',
    'LinkUrl' => '#lead',
]);
$scenarios = Content::block($page, 'Scenarios', [
    'Label' => 'Сценарии',
    'Title' => "Интуитивное управление\nдля пользователя",
    'Text' => 'Сценарии связывают совместимые устройства в понятные действия: вместо управления каждым компонентом по отдельности пользователь выбирает нужный режим.',
    'Items' => [
        ['Title' => 'Запуск просмотра', 'Text' => 'Подготовка источника сигнала и аудиовизуальной системы.'],
        ['Title' => 'Управление освещением', 'Text' => 'Переход между обычным светом и режимом просмотра.'],
        ['Title' => 'Управление шторами', 'Text' => 'Согласование затемнения помещения со сценарием просмотра.'],
        ['Title' => 'Выбор источника', 'Text' => 'Переключение между предусмотренными источниками сигнала.'],
        ['Title' => 'Управление звуком', 'Text' => 'Настройка громкости и доступных звуковых режимов.'],
    ],
]);
$projectsBlock = Content::block($page, 'Projects', [
    'Label' => 'Портфолио',
    'Title' => "Проекты\nAVOXE CINEMA",
    'LinkText' => 'Все проекты',
    'LinkUrl' => '/projects',
]);
$related = Content::block($page, 'Related', [
    'Label' => 'Интеграция и управление',
    'Title' => "Сценарии управления\nсвязывают оборудование",
    'Text' => 'Удобное управление начинается с совместимости устройств и ясного сценария использования — от запуска просмотра до света и звука.',
    'LinkText' => 'Все услуги',
    'LinkUrl' => '/services',
    'Items' => [
        ['Title' => 'AV-оборудование', 'Text' => 'Компоненты и настройка', 'Url' => '/services/av-equipment'],
        ['Title' => 'Проектирование', 'Text' => 'Технические планы', 'Url' => '/services/design'],
        ['Title' => 'Домашний кинотеатр под ключ', 'Text' => 'Связка всех этапов', 'Url' => '/services/home-cinema-turnkey'],
        ['Title' => 'Архитекторам и дизайнерам', 'Text' => 'Координация технических решений', 'Url' => '/partners'],
    ],
]);
?>

<?= $this->render('@app/views/sections/page-hero', [
    'block' => $hero,
    'title' => $page->H1 ?: $hero->Title,
    'image' => 'hero-smart-home.webp',
    'crumbs' => $crumbs,
]) ?>
<?= $this->render('@app/views/sections/feature-list', ['block' => $scenarios, 'image' => 'smart-scenarios.webp', 'imageOpacity' => 0.6, 'mod' => 'feature-list--low']) ?>
<?= $this->render('@app/views/sections/projects-teaser', ['block' => $projectsBlock, 'projects' => array_slice($projects, 0, 3), 'dark' => true]) ?>
<?= $this->render('@app/views/sections/production', [
    'block' => $related,
    'image' => 'smart-related.webp',
    'imageAlt' => 'Панель управления умным домом',
    'imageOpacity' => 0.6,
    'mod' => 'production--raise production--tight',
    'titleClass' => 'h2--62',
]) ?>
<?= $this->render('@app/views/sections/lead', ['block' => $leadBlock, 'form' => $form]) ?>
<?= $this->render('@app/views/sections/faq', ['block' => $faqBlock, 'items' => $faq]) ?>
