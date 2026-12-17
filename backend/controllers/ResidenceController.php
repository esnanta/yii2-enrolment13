<?php

namespace backend\controllers;

use Yii;
use common\models\Residence;
use backend\models\search\ResidenceSearch;
use common\base\BaseController;
use yii\db\Exception;
use yii\db\StaleObjectException;
use yii\web\ConflictHttpException;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\Response;

/**
 * ResidenceController implements the CRUD actions for the Residence model.
 */
class ResidenceController extends BaseController
{
    public function behaviors(): array
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['post'],
                ],
            ],
        ];
    }

    /**
     * Lists all Residence models.
     * @return string
     * @throws ForbiddenHttpException
     */
    public function actionIndex(): string
    {
        $this->checkAccess('residence.index');

        $searchModel = new ResidenceSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Residence model.
     * @param int $id ID
     * @return string
     * @throws ForbiddenHttpException
     * @throws NotFoundHttpException
     */
    public function actionView(int $id): string
    {
        $this->checkAccess('residence.view');
        $model = $this->findModel($id, ['createdBy', 'updatedBy']);
        $this->checkAccess('residence.view', $model);

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    /**
     * Creates a new Residence model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|Response
     * @throws ForbiddenHttpException
     * @throws Exception
     */
    public function actionCreate(): Response|string
    {
        $this->checkAccess('residence.create');

        $model = new Residence();

        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post())) {
            $saved = $model->save();
            if ($saved) {
                $this->flashSuccess(Yii::t('backend', 'Data saved successfully.'));
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing Residence model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return Response|string
     * @throws ForbiddenHttpException
     * @throws NotFoundHttpException
     * @throws Exception
     */
    public function actionUpdate(int $id): Response|string
    {
        $this->checkAccess('residence.update');
        $model = $this->findModel($id);
        $this->checkAccess('residence.update', $model);

        if (Yii::$app->request->isPost) {
            $version = $this->requireExpectedVersion($model, Yii::$app->request->post('expectedVersion'));
            try {
                if (
                    $model->load(Yii::$app->request->post())
                    && $model->save()
                ) {
                    // Native Yii may skip SQL for clean instances. Check the persisted version in that case.
                    if ((int) $model->verlock === $version &&
                        (string) $model::find()->byId($model->getPrimaryKey())->select('verlock')->scalar() !== (string) $version) {
                        throw new StaleObjectException('The record version has changed.');
                    }
                    if ((int) $model->verlock !== $version) {
                        $this->flashSuccess(Yii::t('backend', 'Data updated successfully.'));
                    }
                    return $this->redirect(['view', 'id' => $model->id]);
                }
                // A domain save may report a stale locked source by returning false.
                if ((string) $model::find()->byId($model->getPrimaryKey())->select('verlock')->scalar() !== (string) $version) {
                    throw new StaleObjectException('The record version has changed.');
                }
            } catch (StaleObjectException) {
                throw new ConflictHttpException(Yii::t('common', 'The record has changed. Reload it before trying again.'));
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Residence model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return Response
     * @throws ForbiddenHttpException
     * @throws NotFoundHttpException
     */
    public function actionDelete(int $id): Response
    {
        $this->checkAccess('residence.delete');
        $model = $this->findModel($id);
        $this->checkAccess('residence.delete', $model);
        $this->requireExpectedVersion($model, Yii::$app->request->post('expectedVersion'));
        try {
            $deleted = $model->delete() === 1;
        } catch (StaleObjectException) {
            throw new ConflictHttpException(Yii::t('common', 'The record has changed. Reload it before trying again.'));
        }
        if (!$deleted) {
            $errors = $model->getFirstErrors();
            throw new ConflictHttpException(
                $errors === []
                    ? Yii::t('common', 'Unable to delete the record.')
                    : reset($errors)
            );
        }

        $this->flashSuccess(Yii::t('backend', 'Data deleted successfully.'));
        return $this->redirect(['index']);
    }

    /**
     * Finds the Residence model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Residence the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel(int $id, array $relations = []): Residence
    {
        $model = Residence::find()->andWhere(['id' => $id])->with($relations)->one();
        if ($model !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
}
