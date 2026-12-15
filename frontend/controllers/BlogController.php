<?php

namespace frontend\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use common\models\Blog;
use yii\data\ActiveDataProvider;

class BlogController extends Controller
{
    public function actionIndex()
    {
        $query = Blog::find()
            ->where(['status' => 1])
            ->orderBy(['id' => SORT_DESC]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 5,
            ],
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'blogs' => $dataProvider->getModels(),
        ]);
    }


    public function actionView($slug)
    {
        $model = Blog::find()
            ->where([
                'slug' => $slug,
                'status' => 1
            ])
            ->one();

        if (!$model) {
            throw new NotFoundHttpException('Blog not found.');
        }

        return $this->render('view', [
            'model' => $model,
        ]);
    }
}