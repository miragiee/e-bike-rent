<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%role}}`.
 */
class m261205_092952_create_role_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%role}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(255)->notNull()
        ]);

        $this->batchInsert('{{%role}}', ['name'], [
            ['Пользователь'],
            ['Администратор']
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%role}}');
    }
}
