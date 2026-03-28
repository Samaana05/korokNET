<?php
// migrations/m000000_000000_init.php

use yii\db\Migration;

class m000000_000000_init extends Migration
{
    public function up()
    {
        // Таблица пользователей
        $this->createTable('user', [
            'id' => $this->primaryKey(),
            'username' => $this->string(50)->notNull()->unique(),
            'password' => $this->string(255)->notNull(),
            'full_name' => $this->string(255)->notNull(),
            'phone' => $this->string(20)->notNull(),
            'email' => $this->string(100)->notNull()->unique(),
            'is_admin' => $this->boolean()->defaultValue(false),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        // Таблица заявок
        $this->createTable('application', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'course_name' => $this->string(255)->notNull(),
            'start_date' => $this->date()->notNull(),
            'payment_method' => $this->string(50)->notNull(),
            'status' => $this->string(50)->defaultValue('Новая'),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'review_id' => $this->integer()->null(),
        ]);

        $this->addForeignKey(
            'fk-application-user_id',
            'application',
            'user_id',
            'user',
            'id',
            'CASCADE'
        );
    }

    public function down()
    {
        $this->dropForeignKey('fk-application-user_id', 'application');
        $this->dropTable('application');
        $this->dropTable('user');
    }
}