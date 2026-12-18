<?php

namespace backend\controllers;

use DomainException;
use Yii;
use common\models\ApplicantAlmamater;
use backend\models\search\ApplicantAlmamaterSearch;
use common\base\BaseController;
use yii\db\Exception;
use yii\db\StaleObjectException;
use yii\web\ConflictHttpException;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\Response;
use yii\web\BadRequestHttpException;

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
                    'lookup' => ['get'],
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
        // Existing application-owned search models may predate the relation columns.
        $dataProvider->query->with(['applicant', 'educationalStage']);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'options' => $this->referenceOptions($searchModel, ['office_id', 'applicant_id', 'educational_stage_id', 'event_id', 'residence_id', 'transportation_id']),
        ]);
    }

    public function actionLookup(string $attribute, string $q = '', int $page = 1): Response
    {
        $this->checkAccess('applicantAlmamater.index');
        [$class, $value, $display, $permission, $scope] = match ($attribute) {
            'applicant_id' => [
                \common\models\Applicant::class, 'id', 'title',
                'applicant.index', NULL,
            ],
            default => throw new NotFoundHttpException(),
        };
        $this->checkAccess($permission);

        $q = trim($q);
        if ($page < 1 || $page > 100 || mb_strlen($q) > 100) {
            throw new BadRequestHttpException();
        }
        if (mb_strlen($q) < 2) {
            return $this->asJson(['results' => [], 'pagination' => ['more' => false]]);
        }

        $pageSize = 20;
        $rows = $class::find()
            ->select(['id' => $value, 'text' => $display])
            ->andWhere($scope ?? [])
            ->andWhere(['like', $display, $q])
            ->orderBy([$display => SORT_ASC, $value => SORT_ASC])
            ->offset(($page - 1) * $pageSize)
            ->limit($pageSize + 1)
            ->asArray()
            ->all();

        return $this->asJson([
            'results' => array_slice($rows, 0, $pageSize),
            'pagination' => ['more' => $page < 100 && count($rows) > $pageSize],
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
        $model = $this->findModel($id, ['office', 'applicant', 'educationalStage', 'event', 'residence', 'transportation']);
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
                $saved = \common\models\Registration::writeAdministrativeDetail($model, $model->save(...));
            } catch (DomainException $exception) {
                throw new ConflictHttpException($exception->getMessage());
            } catch (StaleObjectException) {
                throw new ConflictHttpException(Yii::t('common', 'The record has changed. Reload it before trying again.'));
            }
            if ($saved) {
                $this->flashSuccess(Yii::t('backend', 'Data saved successfully.'));
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('create', [
            'model' => $model,
            'options' => $this->referenceOptions($model, ['office_id', 'applicant_id', 'event_id', 'educational_stage_id', 'residence_id', 'transportation_id']),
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
        $model = $this->findModel($id, ['applicant']);
        $this->checkAccess('applicantAlmamater.update', $model);
        if ($model->applicant?->isFinalized()) {
            throw new ConflictHttpException(Yii::t('common', 'This application is already finalized.'));
        }

        if (Yii::$app->request->isPost) {
            $version = $this->requireExpectedVersion($model, Yii::$app->request->post('expectedVersion'));
            try {
                if (
                    $model->load(Yii::$app->request->post())
                    && \common\models\Registration::writeAdministrativeDetail($model, $model->save(...))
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
            } catch (DomainException $exception) {
                throw new ConflictHttpException($exception->getMessage());
            } catch (StaleObjectException) {
                throw new ConflictHttpException(Yii::t('common', 'The record has changed. Reload it before trying again.'));
            }
        }

        return $this->render('update', [
            'model' => $model,
            'options' => $this->referenceOptions($model, ['office_id', 'applicant_id', 'event_id', 'educational_stage_id', 'residence_id', 'transportation_id']),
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
            $deleted = \common\models\Registration::writeAdministrativeDetail($model, static fn (): bool => $model->delete() === 1);
        } catch (DomainException $exception) {
            throw new ConflictHttpException($exception->getMessage());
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
     * Finds the ApplicantAlmamater model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return ApplicantAlmamater the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel(int $id, array $relations = []): ApplicantAlmamater
    {
        $model = ApplicantAlmamater::find()->andWhere(['id' => $id])->with($relations)->one();
        if ($model !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }

    private function referenceOptions(ApplicantAlmamater $model, array $attributes): array
    {
        $options = [];
        foreach ($attributes as $attribute) {
            $options[$attribute] = match ($attribute) {
                'office_id' => \common\models\Office::find()->select(['title', 'id'])->orderBy(['title' => SORT_ASC, 'id' => SORT_ASC])->indexBy('id')->column(),
                'applicant_id' => is_scalar($model->applicant_id) && $model->applicant_id !== ''
                    && Yii::$app->user->can('applicantAlmamater.index')
                    && Yii::$app->user->can('applicant.index')
                    ? \common\models\Applicant::find()->select(['title', 'id'])->andWhere(['id' => $model->applicant_id])->indexBy('id')->column()
                    : [],
                'educational_stage_id' => \common\models\EducationalStage::find()->select(['title', 'id'])->orderBy(['title' => SORT_ASC, 'id' => SORT_ASC])->indexBy('id')->column(),
                'event_id' => \common\models\Event::find()->select(['title', 'id'])->orderBy(['title' => SORT_ASC, 'id' => SORT_ASC])->indexBy('id')->column(),
                'residence_id' => \common\models\Residence::find()->select(['title', 'id'])->orderBy(['title' => SORT_ASC, 'id' => SORT_ASC])->indexBy('id')->column(),
                'transportation_id' => \common\models\Transportation::find()->select(['title', 'id'])->orderBy(['title' => SORT_ASC, 'id' => SORT_ASC])->indexBy('id')->column(),
            };
        }

        return $options;
    }
}
