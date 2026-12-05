<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%rental_status}}`.
 */
class m261205_092753_create_rental_status_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%rental_status}}', [
            'id' => $this->primaryKey(),
            'status' => $this->string(255)->notNull(),
        ]);

        $this->batchInsert('{{%rental_status}}', ['status'], [
            ['Арендован'],
            ['Аренда закончилась']
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%rental_status}}');
    }
}
