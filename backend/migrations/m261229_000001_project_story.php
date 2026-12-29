<?php

use yii\db\Migration;

/**
 * Project page: the scope of work in the summary and two more chapters of the project story.
 */
class m261229_000001_project_story extends Migration
{
    public function safeUp()
    {
        $this->addColumn('Project', 'Works', $this->string(255)->notNull()->defaultValue('')->after('Area'));
        $this->addColumn('Project', 'Integration', $this->text()->null()->after('Solution'));
        $this->addColumn('Project', 'Result', $this->text()->null()->after('Integration'));
    }

    public function safeDown()
    {
        $this->dropColumn('Project', 'Result');
        $this->dropColumn('Project', 'Integration');
        $this->dropColumn('Project', 'Works');
    }
}
