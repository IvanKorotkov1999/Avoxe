<?php

use yii\db\Migration;
use yii\db\Query;

/**
 * Header menu: "Мебель" is a plain link to the recliners page, without a dropdown.
 */
class m261225_000001_furniture_menu_link extends Migration
{
    public function safeUp()
    {
        $ids = (new Query())->select('Id')->from('MenuItem')
            ->where(['Menu' => 'Header', 'ParentId' => null, 'Title' => 'Мебель'])->column($this->db);
        if (!$ids) {
            return;
        }
        $this->delete('MenuItem', ['ParentId' => $ids]);
        $this->update('MenuItem', ['Url' => '/services/recliners'], ['Id' => $ids]);
    }

    public function safeDown()
    {
        return true;
    }
}
