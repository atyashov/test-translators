<?php

namespace frontend\controllers;

use common\models\Translators;
use yii\data\ActiveDataProvider;

class TranslatorsController extends BaseApiController
{

    public function actionTable()
    {
        return new ActiveDataProvider([
            'query' => Translators::find(),

        ]);
    }
}