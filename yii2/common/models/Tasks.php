<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "tasks".
 *
 * @property int $id
 * @property string|null $title
 * @property string|null $description
 * @property int|null $status
 *
 * @property TasksTranslators[] $tasksTranslators
 */
class Tasks extends \yii\db\ActiveRecord
{

    const TASK_NEW = 0;
    const TASK_OPEN = 1;
    const TASK_CLOSE = 2;

    public $worker_id;

    public array $statuses = [
        self::TASK_NEW => 'Новая',
        self::TASK_OPEN => 'В работе',
        self::TASK_CLOSE => 'Выполнена',
    ];

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tasks';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['title', 'description', 'status'], 'default', 'value' => null],
            [['description'], 'string'],
            [['status'], 'integer'],
            [['title'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Title',
            'description' => 'Description',
            'status' => 'Status',
        ];
    }

    /**
     * Gets query for [[TasksTranslators]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTasksTranslators()
    {
        return $this->hasMany(TasksTranslators::class, ['task_id' => 'id']);
    }

    public function setWorker(int $translator_id)
    {
        $worker = new TasksTranslators();
        $worker->translator_id = $translator_id;
        $worker->task_id = $this->id;
        $worker->save();
    }

}
