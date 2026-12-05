<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%rental}}`.
 */
class m261205_093703_create_rental_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%rental}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'bike_id' => $this->integer()->notNull(),
            'start_time' => $this->dateTime()->notNull(),
            'end_time' => $this->dateTime()->null(),
            'status_id' => $this->integer()->notNull(),
        ]);

        $this->createIndex('{{%idx-rental-user_id}}', '{{%rental}}', 'user_id');
        $this->createIndex('{{%idx-rental-bike_id}}', '{{%rental}}', 'bike_id');
        $this->createIndex('{{%idx-rental-status_id}}', '{{%rental}}', 'status_id');

        $this->addForeignKey(
            '{{%fk-rental-user_id}}',
            '{{%rental}}',
            'user_id',
            '{{%user}}',
            'id',
            'RESTRICT',
            'CASCADE'
        );

        $this->addForeignKey(
            '{{%fk-rental-bike_id}}',
            '{{%rental}}',
            'bike_id',
            '{{%bike}}',
            'id',
            'RESTRICT',
            'CASCADE'
        );

        // Внешний ключ на таблицу rental_status
        $this->addForeignKey(
            '{{%fk-rental-status_id}}',
            '{{%rental}}',
            'status_id',
            '{{%rental_status}}',
            'id',
            'RESTRICT',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%rental}}');
    }
}
