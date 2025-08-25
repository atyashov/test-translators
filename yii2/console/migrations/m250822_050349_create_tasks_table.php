<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%tasks}}`.
 */
class m250822_050349_create_tasks_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%tasks}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string(),
            'description' => $this->text(),
            'status' => $this->integer(),
        ]);

        $this->batchInsert('{{%tasks}}', ['title', 'description', 'status'], [
            ['task 1', 'task 1', 0],
            ['task 2', 'task 2', 1],
            ['task 3', 'task 3', 1],
            ['task 4', 'task 4', 0],
            ['task 5', 'task 5', 2],
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%tasks}}');
    }
}
