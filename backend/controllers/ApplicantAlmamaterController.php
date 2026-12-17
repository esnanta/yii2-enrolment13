<?php

namespace backend\controllers;

// @generator-preserve: retains project-specific Applicant behavior.

use Yii;
use common\models\ApplicantAlmamater;
use common\models\Registration;
use DomainException;
use backend\models\search\ApplicantAlmamaterSearch;
use common\base\BaseController;
use yii\db\Exception;
use yii\db\StaleObjectException;
use yii\web\ConflictHttpException;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\Response;

/**
 * ApplicantAlmamaterController implements the CRUD actions for the ApplicantAlmamater model.
 */
class ApplicantAlmamaterController extends BaseController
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
     * Lists all ApplicantAlmamater models.
     * @return string
     * @throws ForbiddenHttpException
     */
    public function actionIndex(): string
    {
        $this->checkAccess('applicantAlmamater.index');

        $searchModel = new ApplicantAlmamaterSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);
        $dataProvider->query->with('applicant');

        $options = [];
        return $this->render('index', [
            'options' => $options,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single ApplicantAlmamater model.
     * @param int $id ID
     * @return string
     * @throws ForbiddenHttpException
     * @throws NotFoundHttpException
     */
    public function actionView(int $id): string
    {
        $this->checkAccess('applicantAlmamater.view');
        $model = $this->findModel($id);
        $this->checkAccess('applicantAlmamater.view', $model);

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    /**
     * Creates a new ApplicantAlmamater model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|Response
     * @throws ForbiddenHttpException
     * @throws Exception
     */
    public function actionCreate(): Response|string
    {
        $this->checkAccess('applicantAlmamater.create');

        $model = new ApplicantAlmamater();

        if (Yii::$app->request->isPost && $model->load(Yii::$app->request->post())) {
            try {
                if (Registration::writeAdministrativeDetail($model, $model->save(...))) {
                    $this->flashSuccess(Yii::t('backend', 'Data saved successfully.'));
                    return $this->redirect(['view', 'id' => $model->id]);
                }
            } catch (DomainException | StaleObjectException $exception) {
                throw new ConflictHttpException($exception->getMessage());
            }
        }

        $options = [];
        return $this->render('create', [
            'options' => $options,
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing ApplicantAlmamater model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return Response|string
     * @throws ForbiddenHttpException
     * @throws NotFoundHttpException
     * @throws Exception
     */
    public function actionUpdate(int $id): Response|string
    {
        $this->checkAccess('applicantAlmamater.update');
        $model = $this->findModel($id);
        $this->checkAccess('applicantAlmamater.update', $model);
        if ($model->applicant?->isFinalized()) {
            throw new ConflictHttpException(Yii::t('common', 'This application is already finalized.'));
        }

        if (Yii::$app->request->isPost) {
            $version = $this->requireExpectedVersion($model, Yii::$app->request->post('expectedVersion'));
            try {
                if ($model->load(Yii::$app->request->post())
                    && Registration::writeAdministrativeDetail($model, $model->save(...))) {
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
            } catch (DomainException $exception) {
                throw new ConflictHttpException($exception->getMessage());
            } catch (StaleObjectException $e) {
                throw new ConflictHttpException(Yii::t('common', 'The record has changed. Reload it before trying again.'));
            }
        }

        $options = [];
        return $this->render('update', [
            'options' => $options,
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing ApplicantAlmamater model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return Response
     * @throws ForbiddenHttpException
     * @throws NotFoundHttpException
     */
    public function actionDelete(int $id): Response
    {
        $this->checkAccess('applicantAlmamater.delete');
        $model = $this->findModel($id);
        $this->checkAccess('applicantAlmamater.delete', $model);
        $this->requireExpectedVersion($model, Yii::$app->request->post('expectedVersion'));
        try {
            $deleted = Registration::writeAdministrativeDetail($model, static fn (): bool => $model->delete() === 1);
        } catch (DomainException $exception) {
            throw new ConflictHttpException($exception->getMessage());
        } catch (StaleObjectException $e) {
            throw new ConflictHttpException(Yii::t('common', 'The record has changed. Reload it before trying again.'));
        }
        if (!$deleted) {
            $errors = $model->getFirstErrors();
            throw new \yii\web\ConflictHttpException(
                $errors === []
                    ? Yii::t('common', 'Unable to delete the record.')
                    : reset($errors)
            );
        }

        $this->flashSuccess(Yii::t('backend', 'Data deleted successfully.'));
        return $this->redirect(['index']);
    }


    /**
     * Finds the ApplicantAlmamater model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return ApplicantAlmamater the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel(int $id): ApplicantAlmamater    {
        if (($model = ApplicantAlmamater::find()->byId($id)->with('applicant')->one()) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }
}
