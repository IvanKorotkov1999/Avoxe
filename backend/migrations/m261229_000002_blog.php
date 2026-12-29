<?php

use yii\db\Migration;

/**
 * Blog and articles: topic of a post, view counter and photo gallery.
 */
class m261229_000002_blog extends Migration
{
    public function safeUp()
    {
        $this->addColumn('Post', 'Rubric', $this->string(120)->notNull()->defaultValue('')->after('Title'));
        $this->addColumn('Post', 'Views', $this->integer()->unsigned()->notNull()->defaultValue(0)->after('IsPublished'));

        $this->createTable('PostMedia', [
            'Id' => $this->primaryKey()->unsigned(),
            'PostId' => $this->integer()->unsigned()->notNull(),
            'MediaId' => $this->integer()->unsigned()->notNull(),
            'SortOrder' => $this->integer()->notNull()->defaultValue(0),
        ], 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB');
        $this->addForeignKey('FK_PostMedia_PostId', 'PostMedia', 'PostId', 'Post', 'Id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('FK_PostMedia_MediaId', 'PostMedia', 'MediaId', 'Media', 'Id', 'CASCADE', 'CASCADE');
    }

    public function safeDown()
    {
        $this->dropTable('PostMedia');
        $this->dropColumn('Post', 'Views');
        $this->dropColumn('Post', 'Rubric');
    }
}
