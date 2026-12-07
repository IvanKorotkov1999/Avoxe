<?php

use yii\db\Migration;

/**
 * Fourth placeholder project so the projects page shows a full 2x2 grid.
 */
class m261207_000003_seed_project_four extends Migration
{
    public function safeUp()
    {
        $now = date('Y-m-d H:i:s');
        $this->insert('Media', [
            'Type' => 'Image',
            'OriginalName' => 'project-04.webp',
            'Path' => '/dist/img/project-04.webp',
            'MimeType' => 'image/webp',
            'Alt' => 'Проект 04',
            'CreatedAt' => $now,
        ]);
        $this->insert('Project', [
            'Slug' => 'project-04',
            'Name' => 'Проект 04',
            'ShortDescription' => 'Название, город и состав работ заполняются по кейсу.',
            'CoverId' => $this->db->getLastInsertID(),
            'SortOrder' => 40,
            'IsPublished' => 1,
            'IsOnHome' => 0,
            'CreatedAt' => $now,
            'UpdatedAt' => $now,
        ]);
    }

    public function safeDown()
    {
        $this->delete('Project', ['Slug' => 'project-04']);
        $this->delete('Media', ['Path' => '/dist/img/project-04.webp']);
    }
}
