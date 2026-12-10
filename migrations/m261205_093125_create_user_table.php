<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%user}}`.
 */
class m261205_093125_create_user_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%user}}', [
            'id' => $this->primaryKey(),
            'email' => $this->string(255)->unique(),
            'password_hash' => $this->string(255),
            'phone' => $this->string(20),
            'role_id' => $this->integer()->notNull()->defaultValue(1),

        ]);

        $this->createIndex(
            '{{%idx-user-role_id}}',
            '{{%user}}',
            'role_id'
        );

        $this->addForeignKey(
            '{{%fk-user-role_id}}',
            '{{%user}}',
            'role_id',
            '{{%role}}',
            'id',
            'RESTRICT',
            'CASCADE'
        );

        $this->batchInsert('{{%user}}', ['email', 'password_hash', 'phone', 'role_id'], [
            [
                'admin@example.com',
                Yii::$app->security->generatePasswordHash('admin123'),
                '+79990000001',
                2, // Админ
            ],
            [
                'client@example.com',
                Yii::$app->security->generatePasswordHash('client123'),
                '+79990000002',
                1, // Клиент
            ],
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%user}}');
    }
}
