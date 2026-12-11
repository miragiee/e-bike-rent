<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%bike}}`.
 */
class m261205_093452_create_bike_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%bike}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(255)->notNull()->comment('Название модели'),
            'type_id' => $this->integer()->notNull()->comment('Тип электровелосипеда'),
            'status_id' => $this->integer()->notNull()->comment('Текущий статус'),
            'image' => $this->string(255)->null()->comment('Путь к фото'),
        ]);

        $this->createIndex(
            '{{%idx-bike-type_id}}',
            '{{%bike}}',
            'type_id'
        );

        $this->createIndex(
            '{{%idx-bike-status_id}}',
            '{{%bike}}',
            'status_id'
        );

        $this->addForeignKey(
            '{{%fk-bike-type_id}}',
            '{{%bike}}',
            'type_id',
            '{{%bike_type}}',
            'id',
            'RESTRICT',
            'CASCADE'
        );

        $this->addForeignKey(
            '{{%fk-bike-status_id}}',
            '{{%bike}}',
            'status_id',
            '{{%bike_status}}',
            'id',
            'RESTRICT',
            'CASCADE'
        );

        $this->batchInsert('{{%bike}}', ['name', 'type_id', 'status_id', 'image'], [
            ['Xiaomi Mi Smart Electric Folding Bike', 1, 1, '@web/images/hero.png'],
            ['Kugoo Kirin V1', 1, 1, '@web/images/kirin.jpg'],
            ['Minako V8 Pro (Курьерский)', 2, 2, '@web/images/minako.jpg'],
            ['Wenbox Monster Pro', 2, 1, '@web/images/wenbox.jpg'],
            ['Cube Reaction Hybrid Pro 500', 3, 2, '@web/images/cube.jpg'],
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%bike}}');
    }
}
