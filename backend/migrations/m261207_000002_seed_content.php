<?php

use yii\db\Migration;

/**
 * Initial content taken from the design mockups: pages, menus, settings,
 * services and placeholder projects / reviews / FAQ to be replaced in the CMS.
 */
class m261207_000002_seed_content extends Migration
{
    private string $now;

    public function safeUp()
    {
        $this->now = date('Y-m-d H:i:s');

        $this->seedSettings();
        $pages = $this->seedPages();
        $this->seedServices($pages);
        $this->seedMenus();
        $this->seedProjects();
        $this->seedReviews();
        $this->seedFaq();
    }

    public function safeDown()
    {
        foreach (['Faq', 'Review', 'ProjectMedia', 'Project', 'MenuItem', 'Service', 'PageBlock', 'Page', 'Media', 'Setting'] as $table) {
            $this->delete($table);
        }
    }

    private function seedSettings(): void
    {
        $rows = [
            ['Contacts', 'SiteName', 'Название сайта', 'AVOXE CINEMA'],
            ['Contacts', 'Phone', 'Телефон', '8 958 500 72 22'],
            ['Contacts', 'Email', 'E-mail', 'info@avoxecinema.ru'],
            ['Contacts', 'TelegramUrl', 'Telegram', 'https://t.me/avoxecinema'],
            ['Contacts', 'MaxUrl', 'Max', '#'],
            ['Contacts', 'WhatsAppUrl', 'WhatsApp', 'https://wa.me/79585007222'],
            ['Contacts', 'VkUrl', 'ВКонтакте', '#'],
            ['Contacts', 'Address', 'Адрес шоурума', ''],
            ['Contacts', 'MapUrl', 'Карта (ссылка или код виджета)', ''],
            ['Contacts', 'IsShowroomEnabled', 'Показывать блок шоурума и запись на визит', '0'],
            ['Footer', 'FooterAbout', 'Текст в подвале', 'Домашние кинотеатры, акустика, AV-интеграция и мебель для индивидуальных проектов.'],
            ['Footer', 'Requisites', 'Реквизиты в подвале', 'ИП Пономарев Николай Анатольевич · ИНН 693901443913 · ОГРНИП 324508100476507'],
            ['Notifications', 'LeadEmails', 'E-mail для заявок (через запятую)', 'info@avoxecinema.ru'],
            ['Notifications', 'TelegramBotToken', 'Токен Telegram-бота', ''],
            ['Notifications', 'TelegramChatIds', 'Чаты Telegram для заявок (через запятую)', ''],
            ['Notifications', 'MaxBotToken', 'Токен бота Max', ''],
            ['Notifications', 'MaxChatIds', 'Чаты Max для заявок (через запятую)', ''],
            ['Analytics', 'YandexMetrikaId', 'Номер счётчика Яндекс Метрики', ''],
            ['Analytics', 'GoogleAnalyticsId', 'Идентификатор Google Analytics', ''],
            ['Analytics', 'YandexVerification', 'Код подтверждения Яндекс Вебмастера', ''],
            ['Analytics', 'GoogleVerification', 'Код подтверждения Google Search Console', ''],
        ];
        foreach ($rows as [$group, $key, $label, $value]) {
            $this->insert('Setting', [
                'Group' => $group, 'Key' => $key, 'Label' => $label, 'Value' => $value, 'UpdatedAt' => $this->now,
            ]);
        }
    }

    /** @return array<string, int> page code => id */
    private function seedPages(): array
    {
        $rows = [
            // Code, Slug, Name, Template, SeoTitle, SeoDescription
            ['Home', '', 'Главная', 'home',
                'AVOXE CINEMA — домашние кинотеатры под ключ, мебель и AV-интеграция',
                'Полный цикл создания домашнего кинотеатра: проектирование, акустика, AV-оборудование, отделка, кресла-реклайнеры собственного производства и финальная настройка.'],
            ['Projects', 'projects', 'Проекты', 'projects', 'Реализованные домашние кинотеатры — проекты AVOXE CINEMA', ''],
            ['Services', 'services', 'Услуги', 'services', 'Услуги AVOXE CINEMA — от проектирования до настройки кинозала', ''],
            ['ServiceTurnkey', 'services/home-cinema-turnkey', 'Домашний кинотеатр под ключ', 'service-turnkey', '', ''],
            ['ServiceDesign', 'services/design', 'Проектирование домашних кинотеатров', 'service-design', '', ''],
            ['ServiceAv', 'services/av-equipment', 'Подбор и монтаж AV-оборудования', 'service-av', '', ''],
            ['ServiceSoundproofing', 'services/soundproofing', 'Звукоизоляционные решения', 'service-soundproofing', '', ''],
            ['ServiceFinishing', 'services/decorative-finishing', 'Декоративная отделка и звукокоррекция', 'service-finishing', '', ''],
            ['ServiceJoinery', 'services/joinery', 'Столярные изделия и корпусная мебель', 'service-joinery', '', ''],
            ['ServiceRecliners', 'services/recliners', 'Кресла-реклайнеры и мягкая мебель на заказ', 'service-recliners', '', ''],
            ['ServiceSmartHome', 'services/smart-home', 'Автоматизация и умный дом', 'service-smart-home', '', ''],
            ['Catalog', 'catalog', 'Кресла-реклайнеры и мягкая мебель', 'catalog', '', ''],
            ['CustomFurniture', 'custom-furniture', 'Реплики мягкой мебели и изготовление на заказ', 'custom-furniture', '', ''],
            ['Production', 'production', 'Производство', 'production', '', ''],
            ['Partners', 'partners', 'Архитекторам и дизайнерам', 'partners', '', ''],
            ['Blog', 'blog', 'Блог', 'blog', '', ''],
            ['Articles', 'articles', 'Статьи', 'articles', '', ''],
            ['Contacts', 'contacts', 'Контакты', 'contacts', '', ''],
            ['Faq', 'faq', 'Вопросы и ответы', 'faq', '', ''],
            ['Feedback', 'feedback', 'Обратная связь', 'feedback', '', ''],
            ['Warranty', 'warranty', 'Гарантия', 'warranty', '', ''],
            ['Delivery', 'delivery', 'Доставка', 'delivery', '', ''],
            ['Payment', 'payment', 'Оплата', 'payment', '', ''],
            ['Privacy', 'privacy', 'Политика конфиденциальности', 'privacy', '', ''],
        ];

        $ids = [];
        foreach ($rows as [$code, $slug, $name, $template, $seoTitle, $seoDescription]) {
            $this->insert('Page', [
                'Code' => $code,
                'Slug' => $slug,
                'Name' => $name,
                'Template' => $template,
                'IsPublished' => 1,
                'IsSystem' => 1,
                'SeoTitle' => $seoTitle ?: "{$name} — AVOXE CINEMA",
                'SeoDescription' => $seoDescription,
                'CreatedAt' => $this->now,
                'UpdatedAt' => $this->now,
            ]);
            $ids[$code] = (int) $this->db->getLastInsertID();
        }
        return $ids;
    }

    private function seedServices(array $pages): void
    {
        $rows = [
            ['ServiceTurnkey', 'Домашний кинотеатр под ключ', 'От обследования помещения и проектирования до интеграции систем и финальной настройки.', 'service-01.webp'],
            ['ServiceDesign', 'Проектирование домашних кинотеатров', 'Планы, акустическая концепция, посадка, инженерные трассы и спецификация оборудования.', 'service-02.webp'],
            ['ServiceAv', 'Подбор и монтаж AV-оборудования', 'Согласованный подбор компонентов, монтаж, настройка и проверка системы.', 'service-03b.webp'],
            ['ServiceSoundproofing', 'Звукоизоляционные решения', 'Диагностика путей передачи звука и подбор конструктивных решений под объект.', 'service-04.webp'],
            ['ServiceFinishing', 'Декоративная отделка и звукокоррекция', 'Согласование материалов, поверхностей и акустических элементов с интерьером.', null],
            ['ServiceJoinery', 'Столярные изделия и корпусная мебель', 'Порталы, ниши и декоративные элементы под проект.', null],
            ['ServiceRecliners', 'Кресла-реклайнеры и мягкая мебель на заказ', 'Подбор моделей и изготовление индивидуальной мебели для домашнего кинозала.', null],
            ['ServiceSmartHome', 'Автоматизация и умный дом', 'Удобное управление AV-системой, сценариями освещения, шторами и климатом.', null],
        ];
        foreach ($rows as $index => [$pageCode, $name, $description, $image]) {
            $this->insert('Service', [
                'PageId' => $pages[$pageCode],
                'Name' => $name,
                'ShortDescription' => $description,
                'ImageId' => $image ? $this->media($image, $name) : null,
                'SortOrder' => ($index + 1) * 10,
                'IsVisible' => 1,
            ]);
        }
    }

    private function seedMenus(): void
    {
        $header = [
            ['Проекты', '/projects', []],
            ['Услуги', '/services', [
                ['Домашний кинотеатр под ключ', '/services/home-cinema-turnkey'],
                ['Проектирование домашних кинотеатров', '/services/design'],
                ['Подбор и монтаж AV-оборудования', '/services/av-equipment'],
                ['Звукоизоляционные решения', '/services/soundproofing'],
                ['Декоративная отделка и звукокоррекция', '/services/decorative-finishing'],
                ['Столярные изделия и корпусная мебель', '/services/joinery'],
                ['Кресла-реклайнеры и мягкая мебель на заказ', '/services/recliners'],
                ['Автоматизация и умный дом', '/services/smart-home'],
            ]],
            ['Мебель', '/catalog', [
                ['Каталог кресел и мебели', '/catalog'],
                ['Реплики и изготовление на заказ', '/custom-furniture'],
            ]],
            ['Производство', '/production', []],
            ['Сотрудничество', '/partners', []],
            ['О компании', '/contacts', [
                ['Блог', '/blog'],
                ['Статьи', '/articles'],
                ['Вопросы и ответы', '/faq'],
                ['Гарантия', '/warranty'],
                ['Доставка', '/delivery'],
                ['Оплата', '/payment'],
                ['Обратная связь', '/feedback'],
            ]],
            ['Контакты', '/contacts', []],
        ];
        foreach ($header as $index => [$title, $url, $children]) {
            $this->insert('MenuItem', ['Menu' => 'Header', 'Title' => $title, 'Url' => $url, 'SortOrder' => ($index + 1) * 10]);
            $parentId = (int) $this->db->getLastInsertID();
            foreach ($children as $childIndex => [$childTitle, $childUrl]) {
                $this->insert('MenuItem', [
                    'Menu' => 'Header', 'ParentId' => $parentId, 'Title' => $childTitle, 'Url' => $childUrl,
                    'SortOrder' => ($childIndex + 1) * 10,
                ]);
            }
        }

        $footer = [
            ['Проекты', '/projects'], ['Услуги', '/services'], ['Мебель', '/catalog'],
            ['Производство', '/production'], ['Сотрудничество', '/partners'], ['О компании', '/contacts'],
            ['Гарантия', '/warranty'], ['Доставка', '/delivery'], ['Оплата', '/payment'],
            ['Блог', '/blog'], ['Статьи', '/articles'], ['Контакты', '/contacts'],
            ['Вопросы и ответы', '/faq'], ['Обратная связь', '/feedback'],
        ];
        foreach ($footer as $index => [$title, $url]) {
            $this->insert('MenuItem', ['Menu' => 'Footer', 'Title' => $title, 'Url' => $url, 'SortOrder' => ($index + 1) * 10]);
        }
    }

    private function seedProjects(): void
    {
        foreach (['01', '02', '03'] as $index => $number) {
            $this->insert('Project', [
                'Slug' => "project-{$number}",
                'Name' => "Проект {$number}",
                'ShortDescription' => 'Название, город и состав работ заполняются по кейсу.',
                'CoverId' => $this->media("project-{$number}.webp", "Проект {$number}"),
                'SortOrder' => ($index + 1) * 10,
                'IsPublished' => 1,
                'IsOnHome' => 1,
                'CreatedAt' => $this->now,
                'UpdatedAt' => $this->now,
            ]);
        }
    }

    private function seedReviews(): void
    {
        for ($i = 1; $i <= 8; $i++) {
            $this->insert('Review', ['Title' => "Благодарность {$i}", 'SortOrder' => $i * 10, 'IsVisible' => 1]);
        }
    }

    private function seedFaq(): void
    {
        $pending = 'Ответ готовится к публикации.';
        $rows = [
            ['Сколько стоит домашний кинотеатр под ключ?', 'Стоимость домашнего кинотеатра зависит от площади помещения, выбранного оборудования, акустических решений, мебели и сложности проекта. Avoxe Cinema разрабатывает индивидуальные решения с учётом ваших пожеланий и бюджета. Оставьте заявку, чтобы получить предварительный расчёт стоимости вашего проекта.'],
            ['Можно ли оборудовать домашний кинотеатр в обычной комнате?', $pending],
            ['Можно ли интегрировать домашний кинотеатр в существующий интерьер?', $pending],
            ['Что такое кресло-реклайнер и чем оно отличается от обычного кресла?', $pending],
            ['Как выбрать кресла для домашнего кинотеатра?', $pending],
            ['С чего начинается проектирование домашнего кинотеатра?', $pending],
            ['Что входит в создание домашнего кинотеатра под ключ?', $pending],
        ];
        foreach ($rows as $index => [$question, $answer]) {
            $this->insert('Faq', [
                'Question' => $question, 'Answer' => $answer, 'IsOnHome' => 1,
                'SortOrder' => ($index + 1) * 10, 'IsVisible' => 1,
            ]);
        }
    }

    /** Registers an image shipped with the frontend build and returns its Media id. */
    private function media(string $file, string $alt): int
    {
        $this->insert('Media', [
            'Type' => 'Image',
            'OriginalName' => $file,
            'Path' => "/dist/img/{$file}",
            'MimeType' => 'image/webp',
            'Alt' => $alt,
            'CreatedAt' => $this->now,
        ]);
        return (int) $this->db->getLastInsertID();
    }
}
