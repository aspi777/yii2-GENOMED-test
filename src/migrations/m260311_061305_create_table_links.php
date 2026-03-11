<?php

declare(strict_types=1);

use app\models\LinkAR;
use yii\db\Migration;

class m260311_061305_create_table_links extends Migration
{
    /**
     * @return void
     */
    public function safeUp(): void
    {
        $this->createTable(LinkAR::tableName(), [
            'id' => $this->primaryKey()->unsigned(),
            'source' => $this->string()->notNull(),
            'short' => $this->string()->notNull(),
            'view_counter' => $this->integer()->notNull()->defaultValue(0),
        ]);
    }

    /**
     * @return void
     */
    public function safeDown(): void
    {
        $this->dropTable(LinkAR::tableName());
    }
}
