<?php

use yii\db\Migration;

/**
 * Initial schema of the AVOXE CINEMA site.
 *
 * Naming convention: tables and columns are PascalCase.
 */
class m261207_000001_init_schema extends Migration
{
    private const OPTIONS = 'ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci';

    public function safeUp()
    {
        // --- Users of the CMS -------------------------------------------------
        $this->createTable('User', [
            'Id' => $this->primaryKey()->unsigned(),
            'Login' => $this->string(64)->notNull()->unique(),
            'Email' => $this->string(190)->notNull()->unique(),
            'Name' => $this->string(190)->notNull()->defaultValue(''),
            'PasswordHash' => $this->string(255)->notNull(),
            'AuthKey' => $this->string(64)->notNull(),
            'Role' => "ENUM('Admin','Editor') NOT NULL DEFAULT 'Editor'",
            'IsActive' => $this->boolean()->notNull()->defaultValue(true),
            'LastLoginAt' => $this->dateTime(),
            'CreatedAt' => $this->dateTime()->notNull(),
            'UpdatedAt' => $this->dateTime()->notNull(),
        ], self::OPTIONS);

        $this->createTable('LoginAttempt', [
            'Id' => $this->primaryKey()->unsigned(),
            'Login' => $this->string(64)->notNull(),
            'Ip' => $this->string(45)->notNull(),
            'IsSuccess' => $this->boolean()->notNull()->defaultValue(false),
            'CreatedAt' => $this->dateTime()->notNull(),
        ], self::OPTIONS);
        $this->createIndex('IX_LoginAttempt_Ip_CreatedAt', 'LoginAttempt', ['Ip', 'CreatedAt']);
        $this->createIndex('IX_LoginAttempt_Login_CreatedAt', 'LoginAttempt', ['Login', 'CreatedAt']);

        // --- Media library ----------------------------------------------------
        $this->createTable('Media', [
            'Id' => $this->primaryKey()->unsigned(),
            'Type' => "ENUM('Image','Video','File') NOT NULL DEFAULT 'Image'",
            'OriginalName' => $this->string(255)->notNull(),
            'Path' => $this->string(255)->notNull(),
            'MimeType' => $this->string(100)->notNull(),
            'Size' => $this->integer()->unsigned()->notNull()->defaultValue(0),
            'Width' => $this->integer()->unsigned(),
            'Height' => $this->integer()->unsigned(),
            'Alt' => $this->string(255)->notNull()->defaultValue(''),
            // Generated variants: {"webp": {"480": "...", "960": "..."}, "jpeg": {...}}
            'Variants' => $this->json(),
            'CreatedAt' => $this->dateTime()->notNull(),
        ], self::OPTIONS);

        // --- Pages and their editable blocks ----------------------------------
        $this->createTable('Page', [
            'Id' => $this->primaryKey()->unsigned(),
            'Code' => $this->string(64)->notNull()->unique(),
            'Slug' => $this->string(190)->notNull()->unique(),
            'Name' => $this->string(190)->notNull(),
            'Template' => $this->string(64)->notNull(),
            'IsPublished' => $this->boolean()->notNull()->defaultValue(true),
            'IsSystem' => $this->boolean()->notNull()->defaultValue(false),
            'SeoTitle' => $this->string(255)->notNull()->defaultValue(''),
            'SeoDescription' => $this->string(500)->notNull()->defaultValue(''),
            'H1' => $this->string(255)->notNull()->defaultValue(''),
            'OgImageId' => $this->integer()->unsigned(),
            'CreatedAt' => $this->dateTime()->notNull(),
            'UpdatedAt' => $this->dateTime()->notNull(),
        ], self::OPTIONS);
        $this->addForeignKey('FK_Page_OgImageId', 'Page', 'OgImageId', 'Media', 'Id', 'SET NULL', 'CASCADE');

        $this->createTable('PageBlock', [
            'Id' => $this->primaryKey()->unsigned(),
            'PageId' => $this->integer()->unsigned()->notNull(),
            'Code' => $this->string(64)->notNull(),
            'Type' => $this->string(64)->notNull(),
            'Label' => $this->string(190)->notNull()->defaultValue(''),
            'Title' => $this->string(500)->notNull()->defaultValue(''),
            'Subtitle' => $this->string(500)->notNull()->defaultValue(''),
            'Text' => $this->text(),
            'LinkText' => $this->string(190)->notNull()->defaultValue(''),
            'LinkUrl' => $this->string(255)->notNull()->defaultValue(''),
            'MediaId' => $this->integer()->unsigned(),
            // Repeating items of the block (steps, advantages, cards...).
            'Items' => $this->json(),
            'SortOrder' => $this->integer()->notNull()->defaultValue(0),
            'IsVisible' => $this->boolean()->notNull()->defaultValue(true),
            'UpdatedAt' => $this->dateTime()->notNull(),
        ], self::OPTIONS);
        $this->createIndex('UX_PageBlock_PageId_Code', 'PageBlock', ['PageId', 'Code'], true);
        $this->addForeignKey('FK_PageBlock_PageId', 'PageBlock', 'PageId', 'Page', 'Id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('FK_PageBlock_MediaId', 'PageBlock', 'MediaId', 'Media', 'Id', 'SET NULL', 'CASCADE');

        $this->createTable('MenuItem', [
            'Id' => $this->primaryKey()->unsigned(),
            'Menu' => "ENUM('Header','Footer') NOT NULL DEFAULT 'Header'",
            'ParentId' => $this->integer()->unsigned(),
            'Title' => $this->string(190)->notNull(),
            'Url' => $this->string(255)->notNull(),
            'SortOrder' => $this->integer()->notNull()->defaultValue(0),
            'IsVisible' => $this->boolean()->notNull()->defaultValue(true),
        ], self::OPTIONS);
        $this->addForeignKey('FK_MenuItem_ParentId', 'MenuItem', 'ParentId', 'MenuItem', 'Id', 'CASCADE', 'CASCADE');

        $this->createTable('Setting', [
            'Id' => $this->primaryKey()->unsigned(),
            'Group' => $this->string(64)->notNull(),
            'Key' => $this->string(64)->notNull()->unique(),
            'Label' => $this->string(190)->notNull()->defaultValue(''),
            'Value' => $this->text(),
            'UpdatedAt' => $this->dateTime()->notNull(),
        ], self::OPTIONS);

        // --- Services ---------------------------------------------------------
        $this->createTable('Service', [
            'Id' => $this->primaryKey()->unsigned(),
            'PageId' => $this->integer()->unsigned()->notNull()->unique(),
            'Name' => $this->string(190)->notNull(),
            'ShortDescription' => $this->string(500)->notNull()->defaultValue(''),
            'ImageId' => $this->integer()->unsigned(),
            'SortOrder' => $this->integer()->notNull()->defaultValue(0),
            'IsVisible' => $this->boolean()->notNull()->defaultValue(true),
        ], self::OPTIONS);
        $this->addForeignKey('FK_Service_PageId', 'Service', 'PageId', 'Page', 'Id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('FK_Service_ImageId', 'Service', 'ImageId', 'Media', 'Id', 'SET NULL', 'CASCADE');

        // --- Portfolio --------------------------------------------------------
        $this->createTable('Project', [
            'Id' => $this->primaryKey()->unsigned(),
            'Slug' => $this->string(190)->notNull()->unique(),
            'Name' => $this->string(190)->notNull(),
            'ObjectType' => $this->string(190)->notNull()->defaultValue(''),
            'City' => $this->string(190)->notNull()->defaultValue(''),
            'Year' => $this->smallInteger()->unsigned(),
            'Area' => $this->string(64)->notNull()->defaultValue(''),
            'ShortDescription' => $this->string(500)->notNull()->defaultValue(''),
            'Task' => $this->text(),
            'Solution' => $this->text(),
            'Description' => $this->text(),
            'CoverId' => $this->integer()->unsigned(),
            'VideoUrl' => $this->string(255)->notNull()->defaultValue(''),
            'VideoId' => $this->integer()->unsigned(),
            'SortOrder' => $this->integer()->notNull()->defaultValue(0),
            'IsPublished' => $this->boolean()->notNull()->defaultValue(true),
            'IsOnHome' => $this->boolean()->notNull()->defaultValue(false),
            'SeoTitle' => $this->string(255)->notNull()->defaultValue(''),
            'SeoDescription' => $this->string(500)->notNull()->defaultValue(''),
            'H1' => $this->string(255)->notNull()->defaultValue(''),
            'OgImageId' => $this->integer()->unsigned(),
            'CreatedAt' => $this->dateTime()->notNull(),
            'UpdatedAt' => $this->dateTime()->notNull(),
        ], self::OPTIONS);
        $this->addForeignKey('FK_Project_CoverId', 'Project', 'CoverId', 'Media', 'Id', 'SET NULL', 'CASCADE');
        $this->addForeignKey('FK_Project_VideoId', 'Project', 'VideoId', 'Media', 'Id', 'SET NULL', 'CASCADE');
        $this->addForeignKey('FK_Project_OgImageId', 'Project', 'OgImageId', 'Media', 'Id', 'SET NULL', 'CASCADE');

        $this->createTable('ProjectMedia', [
            'Id' => $this->primaryKey()->unsigned(),
            'ProjectId' => $this->integer()->unsigned()->notNull(),
            'MediaId' => $this->integer()->unsigned()->notNull(),
            'SortOrder' => $this->integer()->notNull()->defaultValue(0),
        ], self::OPTIONS);
        $this->addForeignKey('FK_ProjectMedia_ProjectId', 'ProjectMedia', 'ProjectId', 'Project', 'Id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('FK_ProjectMedia_MediaId', 'ProjectMedia', 'MediaId', 'Media', 'Id', 'CASCADE', 'CASCADE');

        // --- Catalogue of recliners and furniture -----------------------------
        $this->createTable('ProductCategory', [
            'Id' => $this->primaryKey()->unsigned(),
            'Slug' => $this->string(190)->notNull()->unique(),
            'Name' => $this->string(190)->notNull(),
            'SortOrder' => $this->integer()->notNull()->defaultValue(0),
            'IsVisible' => $this->boolean()->notNull()->defaultValue(true),
        ], self::OPTIONS);

        $this->createTable('Product', [
            'Id' => $this->primaryKey()->unsigned(),
            'CategoryId' => $this->integer()->unsigned(),
            'Slug' => $this->string(190)->notNull()->unique(),
            'Name' => $this->string(190)->notNull(),
            'ShortDescription' => $this->string(500)->notNull()->defaultValue(''),
            'Description' => $this->text(),
            'Dimensions' => $this->text(),
            'Materials' => $this->text(),
            'Equipment' => $this->text(),
            'Price' => $this->decimal(12, 2),
            'IsPriceHidden' => $this->boolean()->notNull()->defaultValue(false),
            'CoverId' => $this->integer()->unsigned(),
            'VideoUrl' => $this->string(255)->notNull()->defaultValue(''),
            'VideoId' => $this->integer()->unsigned(),
            'SortOrder' => $this->integer()->notNull()->defaultValue(0),
            'IsPublished' => $this->boolean()->notNull()->defaultValue(true),
            'SeoTitle' => $this->string(255)->notNull()->defaultValue(''),
            'SeoDescription' => $this->string(500)->notNull()->defaultValue(''),
            'H1' => $this->string(255)->notNull()->defaultValue(''),
            'OgImageId' => $this->integer()->unsigned(),
            'CreatedAt' => $this->dateTime()->notNull(),
            'UpdatedAt' => $this->dateTime()->notNull(),
        ], self::OPTIONS);
        $this->addForeignKey('FK_Product_CategoryId', 'Product', 'CategoryId', 'ProductCategory', 'Id', 'SET NULL', 'CASCADE');
        $this->addForeignKey('FK_Product_CoverId', 'Product', 'CoverId', 'Media', 'Id', 'SET NULL', 'CASCADE');
        $this->addForeignKey('FK_Product_VideoId', 'Product', 'VideoId', 'Media', 'Id', 'SET NULL', 'CASCADE');
        $this->addForeignKey('FK_Product_OgImageId', 'Product', 'OgImageId', 'Media', 'Id', 'SET NULL', 'CASCADE');

        $this->createTable('ProductSpec', [
            'Id' => $this->primaryKey()->unsigned(),
            'ProductId' => $this->integer()->unsigned()->notNull(),
            'Name' => $this->string(190)->notNull(),
            'Value' => $this->string(500)->notNull(),
            'SortOrder' => $this->integer()->notNull()->defaultValue(0),
        ], self::OPTIONS);
        $this->addForeignKey('FK_ProductSpec_ProductId', 'ProductSpec', 'ProductId', 'Product', 'Id', 'CASCADE', 'CASCADE');

        $this->createTable('ProductFinish', [
            'Id' => $this->primaryKey()->unsigned(),
            'ProductId' => $this->integer()->unsigned()->notNull(),
            'Name' => $this->string(190)->notNull(),
            'ColorHex' => $this->string(7)->notNull()->defaultValue(''),
            'ImageId' => $this->integer()->unsigned(),
            'SortOrder' => $this->integer()->notNull()->defaultValue(0),
        ], self::OPTIONS);
        $this->addForeignKey('FK_ProductFinish_ProductId', 'ProductFinish', 'ProductId', 'Product', 'Id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('FK_ProductFinish_ImageId', 'ProductFinish', 'ImageId', 'Media', 'Id', 'SET NULL', 'CASCADE');

        $this->createTable('ProductMedia', [
            'Id' => $this->primaryKey()->unsigned(),
            'ProductId' => $this->integer()->unsigned()->notNull(),
            'MediaId' => $this->integer()->unsigned()->notNull(),
            'SortOrder' => $this->integer()->notNull()->defaultValue(0),
        ], self::OPTIONS);
        $this->addForeignKey('FK_ProductMedia_ProductId', 'ProductMedia', 'ProductId', 'Product', 'Id', 'CASCADE', 'CASCADE');
        $this->addForeignKey('FK_ProductMedia_MediaId', 'ProductMedia', 'MediaId', 'Media', 'Id', 'CASCADE', 'CASCADE');

        // --- Reviews, partner brands, FAQ -------------------------------------
        $this->createTable('Review', [
            'Id' => $this->primaryKey()->unsigned(),
            'Title' => $this->string(190)->notNull(),
            'Author' => $this->string(190)->notNull()->defaultValue(''),
            'Text' => $this->text(),
            'ReviewDate' => $this->date(),
            'ScanId' => $this->integer()->unsigned(),
            'SortOrder' => $this->integer()->notNull()->defaultValue(0),
            'IsVisible' => $this->boolean()->notNull()->defaultValue(true),
        ], self::OPTIONS);
        $this->addForeignKey('FK_Review_ScanId', 'Review', 'ScanId', 'Media', 'Id', 'SET NULL', 'CASCADE');

        $this->createTable('Partner', [
            'Id' => $this->primaryKey()->unsigned(),
            'Type' => "ENUM('Brand','Company') NOT NULL DEFAULT 'Brand'",
            'Name' => $this->string(190)->notNull(),
            'LogoId' => $this->integer()->unsigned(),
            'Url' => $this->string(255)->notNull()->defaultValue(''),
            'SortOrder' => $this->integer()->notNull()->defaultValue(0),
            'IsVisible' => $this->boolean()->notNull()->defaultValue(true),
        ], self::OPTIONS);
        $this->addForeignKey('FK_Partner_LogoId', 'Partner', 'LogoId', 'Media', 'Id', 'SET NULL', 'CASCADE');

        $this->createTable('Faq', [
            'Id' => $this->primaryKey()->unsigned(),
            'Question' => $this->string(500)->notNull(),
            'Answer' => $this->text()->notNull(),
            'IsOnHome' => $this->boolean()->notNull()->defaultValue(false),
            'SortOrder' => $this->integer()->notNull()->defaultValue(0),
            'IsVisible' => $this->boolean()->notNull()->defaultValue(true),
        ], self::OPTIONS);

        // --- Blog (short news) and articles -----------------------------------
        $this->createTable('Post', [
            'Id' => $this->primaryKey()->unsigned(),
            'Type' => "ENUM('News','Article') NOT NULL DEFAULT 'News'",
            'Slug' => $this->string(190)->notNull(),
            'Title' => $this->string(255)->notNull(),
            'Excerpt' => $this->string(1000)->notNull()->defaultValue(''),
            'Content' => 'MEDIUMTEXT',
            'CoverId' => $this->integer()->unsigned(),
            'PublishedAt' => $this->dateTime(),
            'IsPublished' => $this->boolean()->notNull()->defaultValue(false),
            'SeoTitle' => $this->string(255)->notNull()->defaultValue(''),
            'SeoDescription' => $this->string(500)->notNull()->defaultValue(''),
            'H1' => $this->string(255)->notNull()->defaultValue(''),
            'OgImageId' => $this->integer()->unsigned(),
            'CreatedAt' => $this->dateTime()->notNull(),
            'UpdatedAt' => $this->dateTime()->notNull(),
        ], self::OPTIONS);
        $this->createIndex('UX_Post_Type_Slug', 'Post', ['Type', 'Slug'], true);
        $this->createIndex('IX_Post_Type_PublishedAt', 'Post', ['Type', 'IsPublished', 'PublishedAt']);
        $this->addForeignKey('FK_Post_CoverId', 'Post', 'CoverId', 'Media', 'Id', 'SET NULL', 'CASCADE');
        $this->addForeignKey('FK_Post_OgImageId', 'Post', 'OgImageId', 'Media', 'Id', 'SET NULL', 'CASCADE');

        // --- Leads (requests from the site forms) -----------------------------
        $this->createTable('Lead', [
            'Id' => $this->primaryKey()->unsigned(),
            'FormType' => "ENUM('Callback','Estimate','Quote','Service','Product','Partnership','Showroom','Feedback') NOT NULL",
            'Status' => "ENUM('New','InProgress','Done','Cancelled') NOT NULL DEFAULT 'New'",
            'Name' => $this->string(190)->notNull()->defaultValue(''),
            'Phone' => $this->string(32)->notNull()->defaultValue(''),
            'Email' => $this->string(190)->notNull()->defaultValue(''),
            'Company' => $this->string(190)->notNull()->defaultValue(''),
            'Direction' => $this->string(190)->notNull()->defaultValue(''),
            'Message' => $this->text(),
            'VisitAt' => $this->dateTime(),
            'ServiceId' => $this->integer()->unsigned(),
            'ProductId' => $this->integer()->unsigned(),
            'ProductFinishId' => $this->integer()->unsigned(),
            'PageUrl' => $this->string(500)->notNull()->defaultValue(''),
            'PageTitle' => $this->string(255)->notNull()->defaultValue(''),
            'SourceType' => "ENUM('Ads','Search','Referral','Direct') NOT NULL DEFAULT 'Direct'",
            'SourceName' => $this->string(190)->notNull()->defaultValue(''),
            'UtmSource' => $this->string(190)->notNull()->defaultValue(''),
            'UtmMedium' => $this->string(190)->notNull()->defaultValue(''),
            'UtmCampaign' => $this->string(190)->notNull()->defaultValue(''),
            'UtmTerm' => $this->string(190)->notNull()->defaultValue(''),
            'UtmContent' => $this->string(190)->notNull()->defaultValue(''),
            'Referrer' => $this->string(500)->notNull()->defaultValue(''),
            'IsConsentGiven' => $this->boolean()->notNull()->defaultValue(false),
            'Ip' => $this->string(45)->notNull()->defaultValue(''),
            'UserAgent' => $this->string(500)->notNull()->defaultValue(''),
            'ManagerComment' => $this->text(),
            'CreatedAt' => $this->dateTime()->notNull(),
            'UpdatedAt' => $this->dateTime()->notNull(),
        ], self::OPTIONS);
        $this->createIndex('IX_Lead_Status_CreatedAt', 'Lead', ['Status', 'CreatedAt']);
        $this->createIndex('IX_Lead_FormType', 'Lead', 'FormType');
        $this->createIndex('IX_Lead_SourceType', 'Lead', 'SourceType');
        $this->createIndex('IX_Lead_CreatedAt', 'Lead', 'CreatedAt');
        $this->addForeignKey('FK_Lead_ServiceId', 'Lead', 'ServiceId', 'Service', 'Id', 'SET NULL', 'CASCADE');
        $this->addForeignKey('FK_Lead_ProductId', 'Lead', 'ProductId', 'Product', 'Id', 'SET NULL', 'CASCADE');
        $this->addForeignKey('FK_Lead_ProductFinishId', 'Lead', 'ProductFinishId', 'ProductFinish', 'Id', 'SET NULL', 'CASCADE');

        // Files attached to a lead are private: stored outside the web root.
        $this->createTable('LeadFile', [
            'Id' => $this->primaryKey()->unsigned(),
            'LeadId' => $this->integer()->unsigned()->notNull(),
            'OriginalName' => $this->string(255)->notNull(),
            'Path' => $this->string(255)->notNull(),
            'MimeType' => $this->string(100)->notNull(),
            'Size' => $this->integer()->unsigned()->notNull()->defaultValue(0),
            'CreatedAt' => $this->dateTime()->notNull(),
        ], self::OPTIONS);
        $this->addForeignKey('FK_LeadFile_LeadId', 'LeadFile', 'LeadId', 'Lead', 'Id', 'CASCADE', 'CASCADE');
    }

    public function safeDown()
    {
        foreach ([
            'LeadFile', 'Lead', 'Post', 'Faq', 'Partner', 'Review',
            'ProductMedia', 'ProductFinish', 'ProductSpec', 'Product', 'ProductCategory',
            'ProjectMedia', 'Project', 'Service', 'Setting', 'MenuItem',
            'PageBlock', 'Page', 'Media', 'LoginAttempt', 'User',
        ] as $table) {
            $this->dropTable($table);
        }
    }
}
