<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%translators}}`.
 */
class m250819_102932_create_translators_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%translators}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(),
            'contact' => $this->string(),
            'is_weekend_worker' => $this->boolean(),
        ]);

        $this->batchInsert('{{%translators}}', ['name', 'contact', 'is_weekend_worker'], [
            ['worker 1', '1111111111', true],
            ['worker 2', '1111111111', false],
            ['worker 3', '1111111111', true],
            ['worker 4', '1111111111', false],
            ['worker 5', '1111111111', false],
            ['worker 6', '1111111111', true],
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%translators}}');
    }
}
