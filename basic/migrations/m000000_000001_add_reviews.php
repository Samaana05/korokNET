<?php
// migrations/m000000_000001_add_reviews.php

use yii\db\Migration;

class m000000_000001_add_reviews extends Migration
{
    public function up()
    {
        $this->createTable('review', [
            'id' => $this->primaryKey(),
            'application_id' => $this->integer()->notNull(),
            'user_id' => $this->integer()->notNull(),
            'comment' => $this->text()->notNull(),
            'created_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey(
            'fk-review-application_id',
            'review',
            'application_id',
            'application',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-review-user_id',
            'review',
            'user_id',
            'user',
            'id',
            'CASCADE'
        );
    }

    public function down()
    {
        $this->dropForeignKey('fk-review-application_id', 'review');
        $this->dropForeignKey('fk-review-user_id', 'review');
        $this->dropTable('review');
    }
}