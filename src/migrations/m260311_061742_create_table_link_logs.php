<?php

declare(strict_types=1);

use app\models\LinkAR;
use app\models\LogAR;
use yii\db\Expression;
use yii\db\Migration;

class m260311_061742_create_table_link_logs extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp(): void
    {
        $this->createTable(LogAR::tableName(), [
            'id' => $this->primaryKey(),
            'link_id' => $this->integer()->unsigned()->notNull(),
            'request_ip' => $this->string()->notNull(),
            'created_at' => $this->dateTime()->notNull()->defaultValue(new Expression('CURRENT_TIMESTAMP')),
        ]);

        $this->addForeignKey(
            'fk_log_link',
            LogAR::tableName(),
            'link_id',
            LinkAR::tableName(),
            'id'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown(): void
    {
        $this->dropTable(LogAR::tableName());
    }
}
