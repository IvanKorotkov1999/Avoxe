<?php

use yii\db\Migration;
use yii\db\Query;

/**
 * Text edits requested by the client for blocks that may already be saved in the CMS.
 *
 * The views carry the new texts as defaults, but a block saved in the CMS keeps its own
 * copy, so the same edits are applied to the saved copies — only to the fields named in
 * the request, leaving everything else the editors changed as it is.
 */
class m261215_000001_sheet_edits extends Migration
{
    public function safeUp()
    {
        // Home: the fourth direction of the own production.
        $this->patch('Home', 'Production', [], static function (array $items): array {
            if (($items[3]['Title'] ?? '') === 'Мягкая и корпусная мебель') {
                $items[3]['Title'] = 'Столярная и корпусная мебель';
            }
            return $items;
        });

        // Design: the heading in two lines.
        $this->patch('ServiceDesign', 'Docs', [
            'Title' => static fn (string $title): string => preg_replace('/\s+/u', ' ', trim($title)) === 'Важнейшие разделы проекта'
                ? "Важнейшие\nразделы проекта" : $title,
        ]);

        // Decorative finishing.
        $this->patch('ServiceFinishing', 'Stages', [
            'Text' => 'Акустические элементы и декоративные поверхности должны быть не только красивыми, но и функциональными - выполнять функцию коррекции звука.',
        ], static fn (): array => [
            ['Title' => 'Акустические элементы', 'Text' => 'Изготавливаем эксклюзивные декоративные панели под интерьер.'],
            ['Title' => 'Фактурные решения', 'Text' => 'Предлагаем большой выбор материалов, фактур и оттенков.'],
            ['Title' => 'Интеграция в интерьер', 'Text' => 'Продумываем узлы, в которых отделка встречается с инженерными решениями.'],
            ['Title' => 'Результат', 'Text' => 'Декоративная отделка дополняет интерьер и выполняет функцию коррекции звука'],
        ]);
        $this->patch('ServiceFinishing', 'Related', [
            'Label' => 'Согласованный интерьер',
            'Title' => "Единый образ\nдомашнего кинозала",
            'Text' => 'Мебель, фактуры и декоративные поверхности должны сочетаться с техническими решениями.',
        ], static fn (): array => [
            ['Title' => 'Кресла-реклайнеры', 'Text' => 'Изготавливаются на собственном производстве под проект.', 'Url' => '/services/recliners'],
            ['Title' => 'Корпусная мебель', 'Text' => 'Разрабатывается с учетом требований и параметров оборудования.', 'Url' => '/services/joinery'],
            ['Title' => 'Акустические панели', 'Text' => 'Дополняют интерьер и выполняют функцию звукокоррекции помещения.', 'Url' => '/services/soundproofing'],
            ['Title' => 'Комплексная реализация', 'Text' => 'Домашний кинозал под ключ.', 'Url' => '/services/home-cinema-turnkey'],
        ]);

        // Joinery.
        $this->patch('ServiceJoinery', 'Hero', [
            'Text' => "Проектируются и изготавливаются по индивидуальным размерам на\nзаказ, учитывая материалы и архитектуру объекта.",
            'LinkText' => 'Заказать',
        ]);
        $this->patch('ServiceJoinery', 'Makes', ['Title' => 'Что создаём?'], static fn (): array => [
            ['Title' => 'Корпусная мебель', 'Text' => 'Изготавливаем изделия от тумб и шкафов до встроенных систем хранения любой сложности.', 'Photos' => "joinery-1.webp\njoinery-2.webp"],
            ['Title' => 'Акустические двери', 'Text' => 'Производим многослойные акустические двери с индексом звукоизоляции Rw 40-45 дБ.', 'Photos' => "joinery-3.webp\njoinery-4.webp"],
            ['Title' => 'Порталы и ниши', 'Text' => 'Интегрируем их в архитектуру помещения, адаптируя размеры и материалы под интерьер.', 'Photos' => "joinery-5.webp\njoinery-6.webp"],
            ['Title' => "Декоративные и\nакустические панели", 'Text' => 'Создаем декоративные элементы, подбирая материалы, фактуры и отделку, учитывая акустические свойства.', 'Photos' => "joinery-7.webp\njoinery-8.webp"],
        ]);
        $this->patch('ServiceJoinery', 'Stages', [], static function (array $items): array {
            if (isset($items[0])) {
                $items[0]['Text'] = 'Учитываются размеры, соединения и требования к монтажу.';
            }
            if (isset($items[3])) {
                $items[3]['Title'] = 'Контроль качества';
            }
            if (isset($items[4])) {
                $items[4]['Title'] = 'Доставка и монтаж';
            }
            return $items;
        });
        $this->patch('ServiceJoinery', 'Related', [], static fn (): array => [
            ['Title' => 'Проработка идеи', 'Text' => 'Продумываем дизайн, отталкиваясь от концепции.'],
            ['Title' => 'Готовим образцы', 'Text' => 'Предлагаем выкрасы'],
            ['Title' => 'Индивидуальный заказ', 'Text' => 'Изделия по референсу или заданию'],
        ]);
    }

    public function safeDown()
    {
        // The previous texts are not restored: the blocks stay editable in the CMS.
    }

    /**
     * Changes a saved block, if there is one.
     *
     * @param array<string, string|callable> $fields new value, or a function of the saved one;
     *                                               an empty saved field keeps following the view
     * @param callable|null $items                   function of the saved items returning the new ones;
     *                                               skipped while the block has no items of its own
     */
    private function patch(string $pageCode, string $code, array $fields, ?callable $items = null): void
    {
        $row = (new Query())->select(['b.*'])->from(['b' => 'PageBlock'])
            ->innerJoin(['p' => 'Page'], 'p.Id = b.PageId')
            ->where(['p.Code' => $pageCode, 'b.Code' => $code])->one($this->db);
        if (!$row) {
            return;
        }

        $update = [];
        foreach ($fields as $field => $value) {
            $saved = (string) $row[$field];
            if ($saved === '') {
                continue;
            }
            $new = is_callable($value) ? $value($saved) : $value;
            if ($new !== $saved) {
                $update[$field] = $new;
            }
        }
        $saved = json_decode((string) $row['Items'], true);
        if ($items !== null && is_array($saved) && $saved) {
            $new = $items($saved);
            if ($new !== $saved) {
                $update['Items'] = json_encode($new, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            }
        }
        if ($update) {
            $this->update('PageBlock', $update + ['UpdatedAt' => date('Y-m-d H:i:s')], ['Id' => $row['Id']]);
        }
    }
}
