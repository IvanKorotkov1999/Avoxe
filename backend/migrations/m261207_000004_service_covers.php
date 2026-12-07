<?php

use yii\db\Migration;

/**
 * Cover photo and card text of a service for the services page
 * (ImageId / ShortDescription stay for the compact list on the home page).
 */
class m261207_000004_service_covers extends Migration
{
    private const COVERS = [
        'ServiceTurnkey' => ['svc-turnkey.webp', 'От обследования помещения и проектирования до интеграции систем и финальной настройки'],
        'ServiceDesign' => ['svc-design.webp', 'Разработка концепции, акустическое проектирование, 3D визуализация и рабочая документация'],
        'ServiceAv' => ['svc-av.webp', 'Индивидуальный подбор AV-техники, монтаж и настройка системы'],
        'ServiceSoundproofing' => ['svc-soundproofing.webp', 'Анализ объекта, подбор и монтаж оптимальных шумоизоляционных решений'],
        'ServiceFinishing' => ['svc-finishing.webp', 'Согласование материалов, поверхностей и акустических элементов с интерьером'],
        'ServiceJoinery' => ['svc-joinery.webp', 'Порталы, ниши и декоративные элементы под проект'],
        'ServiceRecliners' => ['svc-recliners.webp', 'Подбор моделей и изготовление индивидуальной мебели для домашнего кинозала'],
        'ServiceSmartHome' => ['svc-smart-home.webp', 'Удобное управление AV-системой, сценариями освещения, шторами и климатом'],
    ];

    public function safeUp()
    {
        $this->addColumn('Service', 'CoverId', $this->integer()->unsigned()->after('ImageId'));
        $this->addColumn('Service', 'CardText', $this->string(500)->notNull()->defaultValue('')->after('ShortDescription'));
        $this->addForeignKey('FK_Service_CoverId', 'Service', 'CoverId', 'Media', 'Id', 'SET NULL', 'CASCADE');

        $now = date('Y-m-d H:i:s');
        foreach (self::COVERS as $pageCode => [$file, $text]) {
            $service = (new \yii\db\Query())->select(['s.Id', 's.Name'])->from(['s' => 'Service'])
                ->innerJoin(['p' => 'Page'], 'p.Id = s.PageId')->where(['p.Code' => $pageCode])->one($this->db);
            if (!$service) {
                continue;
            }
            $this->insert('Media', [
                'Type' => 'Image',
                'OriginalName' => $file,
                'Path' => "/dist/img/{$file}",
                'MimeType' => 'image/webp',
                'Alt' => $service['Name'],
                'CreatedAt' => $now,
            ]);
            $this->update('Service', ['CoverId' => $this->db->getLastInsertID(), 'CardText' => $text], ['Id' => $service['Id']]);
        }
    }

    public function safeDown()
    {
        $this->dropForeignKey('FK_Service_CoverId', 'Service');
        $this->dropColumn('Service', 'CoverId');
        $this->dropColumn('Service', 'CardText');
        $this->delete('Media', ['like', 'Path', '/dist/img/svc-%', false]);
    }
}
