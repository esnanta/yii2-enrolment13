<?php

namespace backend\controllers;

use backend\models\search\ReligionSearch;
use common\base\BaseController;
use common\models\Religion;
use Yii;
use yii\db\StaleObjectException;
use yii\web\ConflictHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class ReligionController extends BaseController
{
    public function actionIndex(): string
    {
        $this->checkAccess('religion.index');
        $searchModel = new ReligionSearch();

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $searchModel->search(Yii::$app->request->queryParams),
        ]);
    }

    public function actionView(int $id): string
    {
        return $this->render('view', ['model' => $this->findModel($id, 'religion.view')]);
    }

    public function actionCreate(): string|Response
    {
        $this->checkAccess('religion.create');
        $model = new Religion();
        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post()) && $model->save()) {
            $this->flashSuccess(Yii::t('backend', 'Record created.'));
            return $this->redirect(['view', 'id' => $model->id]);
        }
        return $this->render('create', ['model' => $model]);
    }

    public function actionUpdate(int $id): string|Response
    {
        $model = $this->findModel($id, 'religion.update');
        $request = Yii::$app->request;
        if ($request->isPost) {
            $this->requireExpectedVersion($model, $request->post('expectedVersion'));
            if ($model->load($request->post())) {
                if ($model->getDirtyAttributes() === []) {
                    return $this->redirect(['view', 'id' => $model->id]);
                }
                try {
                    if ($model->save()) {
                        $this->flashSuccess(Yii::t('backend', 'Record updated.'));
                        return $this->redirect(['view', 'id' => $model->id]);
                    }
                } catch (StaleObjectException) {
                    throw new ConflictHttpException(Yii::t('backend', 'The record has changed. Reload it before trying again.'));
                }
            }
        }
        return $this->render('update', ['model' => $model]);
    }

    public function actionDelete(int $id): Response
    {
        $model = $this->findModel($id, 'religion.delete');
        $this->requireExpectedVersion($model, Yii::$app->request->post('expectedVersion'));
        if ($model->delete() !== 1) {
            throw new ConflictHttpException(Yii::t('backend', 'The record could not be deleted. Reload it before trying again.'));
        }
        $this->flashSuccess(Yii::t('backend', 'Record deleted.'));
        return $this->redirect(['index']);
    }

    private function findModel(int $id, string $permission): Religion
    {
        $this->checkAccess($permission);
        $model = Religion::findOne($id);
        if ($model === null) {
            throw new NotFoundHttpException(Yii::t('backend', 'The requested record was not found.'));
        }
        $this->checkAccess($permission, $model);
        return $model;
    }
}
