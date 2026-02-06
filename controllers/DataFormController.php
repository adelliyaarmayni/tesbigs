<?php

namespace app\controllers;

use Yii;
use app\models\DataForm;
use app\models\Registrasi;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

class DataFormController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    public function actionCreate($id_registrasi)
    {
        $registrasi = Registrasi::findOne($id_registrasi);
        if ($registrasi === null) {
            throw new NotFoundHttpException('Data registrasi tidak ditemukan');
        }

        $model = new DataForm();
        $model->id_registrasi = $id_registrasi;
        $model->create_time_at = date('Y-m-d H:i:s');

        if (Yii::$app->request->isPost) {
            $post = Yii::$app->request->post('FormData', []);
            $post['created_at'] = date('Y-m-d H:i:s');
            $model->data = json_encode($post, JSON_PRETTY_PRINT);

            if ($model->save(false)) {
                return $this->redirect([
                    'print',
                    'id' => $model->id_form_data
                ]);
            }
        }

        return $this->render('create', [
            'model' => $model,
            'registrasi' => $registrasi
        ]);
    }

    public function actionUpdate($id)
    {
        $model = DataForm::findOne($id);
        if ($model === null) {
            throw new NotFoundHttpException('Data form tidak ditemukan.');
        }

        if (Yii::$app->request->isPost) {
            $model->data = json_encode(
                Yii::$app->request->post('FormData', []),
                JSON_PRETTY_PRINT
            );
            $model->save(false);

            return $this->redirect([
                'print',
                'id' => $model->id_form_data
            ]);
        }

        return $this->render('create', [
            'model' => $model
        ]);
    }

    public function actionPrint($id)
    {
        $model = DataForm::findOne($id);
        if ($model === null) {
            throw new NotFoundHttpException('Data form tidak ditemukan.');
        }

        $data = json_decode($model->data, true);

        return $this->renderPartial('print', [
            'model' => $model,
            'data' => $data
        ]);
    }
}
