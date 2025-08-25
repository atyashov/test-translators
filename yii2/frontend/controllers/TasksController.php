<?php

namespace frontend\controllers;

use common\models\Tasks;
use Yii;
use yii\web\NotFoundHttpException;

class TasksController extends BaseApiController
{

    public function actionCreate()
    {
        $model = new Tasks();
        $post = Yii::$app->request->post();
        $model->load($post);
        $model->save();
        if ($model->status === Tasks::TASK_OPEN && $model->worker_id) {
            $model->setWorker($model->worker_id);
        }
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $post = Yii::$app->request->post();
        $model->load($post);
        if ($model->isAttributeChanged('status') && $model->status === Tasks::TASK_OPEN) {
            $model->setWorker($model->worker_id);
        }
        $model->save();
    }

    protected function findModel($id)
    {
        if (($model = Tasks::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('The requested page does not exist.');
    }

}