<?php

namespace backend\controllers;

use backend\models\ApplicantCreateForm;
use backend\models\search\ApplicantSearch;
use common\base\BaseController;
use common\models\Applicant;
use common\models\Event;
use common\models\User;
use Yii;
use yii\helpers\ArrayHelper;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class ApplicantController extends BaseController
{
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
        if ($request->isPost && $model->load($request->post()) && ($applicant = $model->save()) !== null) {
            $this->flashSuccess(Yii::t('backend', 'Applicant created.'));
            return $this->redirect(['view', 'id' => $applicant->id]);
        }

        return $this->render('create', ['model' => $model, 'events' => $this->eventOptions()]);
    }

    private function eventOptions(): array
    {
        return ArrayHelper::map(Event::find()->select(['id', 'title'])
            ->orderBy(['date_start' => SORT_DESC, 'id' => SORT_DESC])->asArray()->all(), 'id', 'title');
    }

    public function actionView(int $id): string
    {
        $this->checkAccess(User::ROLE_ADMINISTRATOR);

        $model = Applicant::find()->byId($id)->with([
            'event',
            'religion',
            'approvedBy',
            'applicantAlmamaters.educationalStage',
            'applicantFamilies.occupation',
            'applicantDocuments.document',
            'applicantGrades.course',
            'applicantGrades.semester',
        ])->one();

        if ($model === null) {
            throw new NotFoundHttpException(Yii::t('backend', 'The requested record was not found.'));
        }

        return $this->render('view', [
            'model' => $model,
            'statuses' => $this->statusLabels(),
            'familyTypes' => [
                1 => Yii::t('backend', 'Father'),
                2 => Yii::t('backend', 'Mother'),
                3 => Yii::t('backend', 'Guardian'),
            ],
        ]);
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
