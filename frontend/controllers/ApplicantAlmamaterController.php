<?php

namespace frontend\controllers;

use common\base\BaseActiveRecord;
use common\models\Applicant;
use common\models\ApplicantAlmamater;
use common\models\EducationalStage;
use common\models\Registration;
use common\models\RegistrationDetails;
use DomainException;
use Yii;
use yii\web\ConflictHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class ApplicantAlmamaterController extends ApplicantDetailController
{
    protected const SECTION = 'school';

    public function actionIndex(?int $id = null, ?int $detailId = null, string $level = EducationalStage::LEVEL_SD): string|Response
    {
        $applicant = $this->resolveApplicant($id);
        if (!$applicant) {
            return $this->redirect(['/applicant/index']);
        }
        $details = new RegistrationDetails(static::SECTION);
        if ($detailId !== null) {
            $detail = $details->record($applicant, $detailId) ?? throw new NotFoundHttpException();
            $level = $this->levelFor($detail);
            $this->school($applicant, $level);
        } else {
            $detail = $this->school($applicant, $level);
        }
        $editable = Registration::canEdit($applicant, $this->currentEvent());
        return $this->renderDetail($applicant, $details, $detail, $editable ? 'update' : 'view');
    }

    public function actionCreate(int $id): string|Response
    {
        $this->findOwn($id);
        return $this->redirect(['index', 'id' => $id]);
    }

    private function school(Applicant $applicant, string $level): ApplicantAlmamater
    {
        if (!isset(EducationalStage::PREVIOUS_SCHOOL_LEVELS[$level])) {
            throw new NotFoundHttpException();
        }
        try {
            $stage = EducationalStage::findPreviousSchoolStage($level)
                ?? throw new DomainException('The required previous-school reference is unavailable.');
            return ApplicantAlmamater::forStage($applicant, (int) $stage->id);
        } catch (DomainException $exception) {
            throw new ConflictHttpException($exception->getMessage());
        }
    }

    private function levelFor(BaseActiveRecord $detail): string
    {
        try {
            foreach (EducationalStage::PREVIOUS_SCHOOL_LEVELS as $level => $title) {
                $stage = EducationalStage::findPreviousSchoolStage($level);
                if ($stage !== null && (int) $stage->id === (int) $detail->educational_stage_id) {
                    return $level;
                }
            }
        } catch (DomainException $exception) {
            throw new ConflictHttpException($exception->getMessage());
        }
        throw new NotFoundHttpException();
    }

    protected function saveRecord(RegistrationDetails $details, Applicant $applicant, ?int $detailId): BaseActiveRecord
    {
        if ($detailId !== null) {
            $row = parent::saveRecord($details, $applicant, $detailId);
            $this->school($applicant, $this->levelFor($row));
            return $row;
        }
        $level = Yii::$app->request->get('level');
        if (!is_string($level)) {
            throw new NotFoundHttpException();
        }
        $row = $this->school($applicant, $level);
        if (!$row->isNewRecord) {
            throw new ConflictHttpException('This school record already exists. Reload the form.');
        }
        return $row;
    }

    protected function savedRoute(int $id, BaseActiveRecord $detail): array
    {
        return ['index', 'id' => $id, 'level' => $this->levelFor($detail)];
    }

    protected function renderDetail(Applicant $applicant, RegistrationDetails $details, BaseActiveRecord $detail, string $page): string|Response
    {
        $level = $this->levelFor($detail);
        $this->school($applicant, $level);
        $this->view->params['schoolLevel'] = $level;
        if ($page === 'create') {
            $page = 'update';
        }
        return parent::renderDetail($applicant, $details, $detail, $page);
    }
}
