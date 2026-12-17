<?php

namespace backend\controllers;

// @generator-preserve: retains project-specific Applicant behavior.

use backend\models\ApplicantCreateForm;
use backend\models\search\ApplicantSearch;
use common\base\BaseController;
use common\models\Applicant;
use common\models\Event;
use common\models\Registration;
use common\models\RegistrationDocuments;
use common\models\Religion;
use common\models\User;
use DomainException;
use Yii;
use yii\db\StaleObjectException;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\ConflictHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class ApplicantController extends BaseController
{
    public function behaviors(): array
    {
        return [
            'verbs' => ['class' => VerbFilter::class, 'actions' => [
                'approve' => ['POST'], 'reject' => ['POST'], 'portrait' => ['GET', 'HEAD'],
                'delete' => ['POST'], 'cancel-finalization' => ['POST'],
            ]],
        ];
    }

    public function actionIndex(): string
    {
        $this->checkAccess(User::ROLE_ADMINISTRATOR);

        $searchModel = new ApplicantSearch();
        $provider = $searchModel->search(Yii::$app->request->queryParams);
        $provider->query->with('event');

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $provider,
            'events' => $this->eventOptions(),
            'statuses' => $this->statusLabels(),
        ]);
    }

    public function actionCreate(): string|Response
    {
        $this->checkAccess(User::ROLE_ADMINISTRATOR);
        $this->checkAccess('applicant.create');

        $model = new ApplicantCreateForm();
        $request = Yii::$app->request;
        if ($request->isPost && $model->load($request->post())) {
            try {
                $applicant = $model->save();
            } catch (DomainException $exception) {
                throw new ConflictHttpException($exception->getMessage());
            }
            if ($applicant !== null) {
                $this->flashSuccess(Yii::t('backend', 'Applicant created.'));
                return $this->redirect(['view', 'id' => $applicant->id]);
            }
        }

        return $this->render('create', [
            'model' => $model,
            'events' => $this->eventOptions(),
            'religions' => $this->religionOptions(),
        ]);
    }

    private function eventOptions(): array
    {
        return ArrayHelper::map(Event::find()->select(['id', 'title'])
            ->orderBy(['date_start' => SORT_DESC, 'id' => SORT_DESC])->asArray()->all(), 'id', 'title');
    }

    private function religionOptions(): array
    {
        return ArrayHelper::map(Religion::find()->select(['id', 'title'])
            ->orderBy(['title' => SORT_ASC, 'id' => SORT_ASC])->asArray()->all(), 'id', 'title');
    }

    public function actionView(int $id): string
    {
        $this->checkAccess(User::ROLE_ADMINISTRATOR);

        $model = $this->findApplicant($id, [
            'event',
            'religion',
            'approvedBy',
            'applicantAlmamaters.educationalStage',
            'applicantFamilies.occupation',
            'applicantDocuments.document',
            'applicantGrades.course',
            'applicantGrades.semester',
        ]);

        return $this->render('view', [
            'model' => $model,
            'hasPortrait' => (new RegistrationDocuments())->hasPortrait($model->file_name),
            'statuses' => $this->statusLabels(),
            'familyTypes' => [
                1 => Yii::t('backend', 'Father'),
                2 => Yii::t('backend', 'Mother'),
                3 => Yii::t('backend', 'Guardian'),
            ],
        ]);
    }

    public function actionPortrait(int $id): Response
    {
        $this->checkAccess(User::ROLE_ADMINISTRATOR);
        $applicant = $this->findApplicant($id);
        $stream = RegistrationDocuments::isPortrait($applicant->file_name)
            ? (new RegistrationDocuments())->stream($applicant->file_name) : null;
        if ($stream === null) {
            throw new NotFoundHttpException();
        }
        Yii::$app->response->headers->set('Cache-Control', 'private, no-store');
        return Yii::$app->response->sendStreamAsFile($stream, 'portrait.jpg', ['mimeType' => 'image/jpeg', 'inline' => true]);
    }

    public function actionUpdate(int $id): string|Response
    {
        $this->checkAccess(User::ROLE_ADMINISTRATOR);
        $model = $this->findApplicant($id);
        if ($model->isFinalized()) {
            throw new ConflictHttpException(Yii::t('common', 'This application is already finalized.'));
        }
        $model->scenario = Applicant::SCENARIO_ADMIN_EDIT;
        $request = Yii::$app->request;

        if ($request->isPost) {
            $version = $this->requireExpectedVersion($model, $request->post('expectedVersion'));
            if ($model->load($request->post())) {
                try {
                    if ($model->save()) {
                        if (!$model->matchesLockVersion($version)) {
                            $this->flashSuccess(Yii::t('backend', 'Applicant updated.'));
                        } else {
                            $this->requireExpectedVersion($this->findApplicant($id), $version);
                        }
                        return $this->redirect(['view', 'id' => $id]);
                    }
                } catch (StaleObjectException $exception) {
                    throw new ConflictHttpException(Yii::t('common', 'The record has changed. Reload it before trying again.'));
                }
            }
        }

        return $this->render('update', [
            'model' => $model,
            'religions' => $this->religionOptions(),
        ]);
    }

    public function actionDelete(int $id): Response
    {
        $this->checkAccess(User::ROLE_ADMINISTRATOR);
        $model = $this->findApplicant($id);
        $this->requireExpectedVersion($model, Yii::$app->request->post('expectedVersion'));
        try {
            Registration::requireDraft($model);
            if (Event::withRegistrationLock($model->delete(...)) !== 1) {
                throw new ConflictHttpException(Yii::t('common', 'The record has changed. Reload it before trying again.'));
            }
        } catch (DomainException $exception) {
            throw new ConflictHttpException($exception->getMessage());
        }
        $this->flashSuccess(Yii::t('backend', 'Applicant deleted.'));

        return $this->redirect(['index']);
    }

    public function actionCancelFinalization(int $id): Response
    {
        $this->checkAccess(User::ROLE_ADMINISTRATOR);
        try {
            Event::withRegistrationLock(function () use ($id): void {
                $model = $this->findApplicant($id);
                $version = $this->requireExpectedVersion($model, Yii::$app->request->post('expectedVersion'));
                if (!$model->isFinalized()) {
                    throw new ConflictHttpException(Yii::t('backend', 'This application is already a draft.'));
                }
                if (!$model->setFinalized(false, $version)) {
                    throw new ConflictHttpException(Yii::t('backend', 'Finalization could not be cancelled.'));
                }
            });
        } catch (DomainException | StaleObjectException $exception) {
            throw new ConflictHttpException($exception->getMessage());
        }

        $this->flashSuccess(Yii::t('backend', 'Finalization cancelled.'));
        return $this->redirect(['view', 'id' => $id]);
    }

    public function actionApprove(int $id): Response
    {
        return $this->saveDecision($id, Applicant::APPROVAL_STATUS_APPROVE);
    }

    public function actionReject(int $id): Response
    {
        return $this->saveDecision($id, Applicant::APPROVAL_STATUS_REJECT);
    }

    private function saveDecision(int $id, int $decision): Response
    {
        $this->checkAccess(User::ROLE_ADMINISTRATOR);
        $model = $this->findApplicant($id);
        $version = $this->requireExpectedVersion($model, Yii::$app->request->post('expectedVersion'));
        try {
            if (!$model->setApprovalDecision($decision, (int) Yii::$app->user->id, $version)) {
                throw new ConflictHttpException(Yii::t('backend', 'The admission decision could not be saved.'));
            }
        } catch (StaleObjectException $exception) {
            throw new ConflictHttpException(Yii::t('common', 'The record has changed. Reload it before trying again.'));
        }
        $this->flashSuccess(Yii::t('backend', 'Admission decision saved.'));

        return $this->redirect(['view', 'id' => $id]);
    }

    private function findApplicant(int $id, array $relations = []): Applicant
    {
        return Applicant::find()->byId($id)->with($relations)->one()
            ?? throw new NotFoundHttpException(Yii::t('backend', 'The requested record was not found.'));
    }

    private function statusLabels(): array
    {
        return [
            'final' => [
                Applicant::FINAL_STATUS_NO => Yii::t('backend', 'Draft'),
                Applicant::FINAL_STATUS_YES => Yii::t('backend', 'Finalized'),
            ],
            'approval' => [
                Applicant::APPROVAL_STATUS_UNCONFIRM => Yii::t('backend', 'Pending confirmation'),
                Applicant::APPROVAL_STATUS_APPROVE => Yii::t('backend', 'Approved'),
                Applicant::APPROVAL_STATUS_REJECT => Yii::t('backend', 'Rejected'),
            ],
        ];
    }
}
