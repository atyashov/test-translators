<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "tasks_translators".
 *
 * @property int $id
 * @property int $translator_id
 * @property int $task_id
 *
 * @property Tasks $task
 * @property Translators $translator
 */
class TasksTranslators extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'tasks_translators';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['translator_id', 'task_id'], 'required'],
            [['translator_id', 'task_id'], 'integer'],
            [['task_id'], 'exist', 'skipOnError' => true, 'targetClass' => Tasks::class, 'targetAttribute' => ['task_id' => 'id']],
            [['translator_id'], 'exist', 'skipOnError' => true, 'targetClass' => Translators::class, 'targetAttribute' => ['translator_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'translator_id' => 'Translator ID',
            'task_id' => 'Task ID',
        ];
    }

    /**
     * Gets query for [[Task]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTask()
    {
        return $this->hasOne(Tasks::class, ['id' => 'task_id']);
    }

    /**
     * Gets query for [[Translator]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTranslator()
    {
        return $this->hasOne(Translators::class, ['id' => 'translator_id']);
    }

}
