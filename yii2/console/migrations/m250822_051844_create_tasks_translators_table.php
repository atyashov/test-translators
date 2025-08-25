<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%tasks_translators}}`.
 * Has foreign keys to the tables:
 *
 * - `{{%translators}}`
 * - `{{%tasks}}`
 */
class m250822_051844_create_tasks_translators_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%tasks_translators}}', [
            'id' => $this->primaryKey(),
            'translator_id' => $this->integer()->notNull(),
            'task_id' => $this->integer()->notNull(),
        ]);

        // creates index for column `translator_id`
        $this->createIndex(
            '{{%idx-tasks_translators-translator_id}}',
            '{{%tasks_translators}}',
            'translator_id'
        );

        // add foreign key for table `{{%translators}}`
        $this->addForeignKey(
            '{{%fk-tasks_translators-translator_id}}',
            '{{%tasks_translators}}',
            'translator_id',
            '{{%translators}}',
            'id',
            'CASCADE'
        );

        // creates index for column `task_id`
        $this->createIndex(
            '{{%idx-tasks_translators-task_id}}',
            '{{%tasks_translators}}',
            'task_id'
        );

        // add foreign key for table `{{%tasks}}`
        $this->addForeignKey(
            '{{%fk-tasks_translators-task_id}}',
            '{{%tasks_translators}}',
            'task_id',
            '{{%tasks}}',
            'id',
            'CASCADE'
        );

        $this->batchInsert('{{%tasks_translators}}', ['translator_id', 'task_id'], [
            [2, 2],
            [3, 3],
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        // drops foreign key for table `{{%translators}}`
        $this->dropForeignKey(
            '{{%fk-tasks_translators-translator_id}}',
            '{{%tasks_translators}}'
        );

        // drops index for column `translator_id`
        $this->dropIndex(
            '{{%idx-tasks_translators-translator_id}}',
            '{{%tasks_translators}}'
        );

        // drops foreign key for table `{{%tasks}}`
        $this->dropForeignKey(
            '{{%fk-tasks_translators-task_id}}',
            '{{%tasks_translators}}'
        );

        // drops index for column `task_id`
        $this->dropIndex(
            '{{%idx-tasks_translators-task_id}}',
            '{{%tasks_translators}}'
        );

        $this->dropTable('{{%tasks_translators}}');
    }
}
