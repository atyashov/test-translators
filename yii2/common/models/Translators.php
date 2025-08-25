<?php

namespace common\models;

use Yii;

/**
 * This is the model class for table "translators".
 *
 * @property int $id
 * @property string|null $name
 * @property string|null $contact
 * @property int|null $is_weekend_worker
 *
 * @property TasksTranslators[] $tasksTranslators
 */
class Translators extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'translators';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'contact', 'is_weekend_worker'], 'default', 'value' => null],
            [['is_weekend_worker'], 'integer'],
            [['name', 'contact'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'contact' => 'Contact',
            'is_weekend_worker' => 'Is Weekend Worker',
        ];
    }

    public function fields()
    {
        return array_merge(parent::fields(), ['isBusy']);
    }

    public function extraFields() : array
    {
        return ['isBusy'];
    }

    /**
     * Gets query for [[TasksTranslators]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTasksTranslators()
    {
        return $this->hasMany(TasksTranslators::class, ['translator_id' => 'id']);
    }

    public function getIsBusy() : bool
    {
        return $this->hasMany(Tasks::class, ['id' => 'task_id'])
            ->viaTable('tasks_translators', ['translator_id' => 'id'])
            ->andWhere(['status' => 1])->exists();
    }

}
