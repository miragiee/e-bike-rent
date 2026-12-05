<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%bike_status}}`.
 */
class m261205_092542_create_bike_status_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%bike_status}}', [
            'id' => $this->primaryKey(),
            'status' => $this->string(255)->notNull(),
        ]);

        $this->batchInsert('{{%bike_status}}', ['status'], [
            ['Арендован'],
            ['Доступен к аренде']
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%bike_status}}');
    }
}
