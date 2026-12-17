<?php

namespace frontend\controllers;

use common\base\BaseActiveRecord;
use common\models\Applicant;
use common\models\ApplicantFamily;
use common\models\Registration;
use common\models\RegistrationDetails;
use Yii;
use yii\web\ConflictHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class ApplicantFamilyController extends ApplicantDetailController
{
    protected const SECTION = 'family';

    public function actionIndex(?int $id = null, ?int $detailId = null, int $type = ApplicantFamily::FAMILY_TYPE_FATHER): string|Response
    {
        $applicant = $this->resolveApplicant($id);
        if (!$applicant) {
            return $this->redirect(['/applicant/index']);
        }
        $details = new RegistrationDetails(static::SECTION);
        $detail = $detailId === null ? $this->family($applicant, $type)
            : ($details->record($applicant, $detailId) ?? throw new NotFoundHttpException());
        $editable = Registration::canEdit($applicant, $this->currentEvent());
        return $this->renderDetail($applicant, $details, $detail, $editable ? 'update' : 'view');
    }

    public function actionCreate(int $id): string|Response
    {
        $this->findOwn($id);
        return $this->redirect(['index', 'id' => $id]);
    }

    private function family(Applicant $applicant, int $type): ApplicantFamily
    {
        if (!in_array($type, ApplicantFamily::FAMILY_TYPES, true)) {
            throw new NotFoundHttpException();
        }
        $rows = ApplicantFamily::find()->andWhere(['applicant_id' => $applicant->id, 'family_type' => $type])->limit(2)->all();
        if (count($rows) > 1) {
            throw new ConflictHttpException('More than one family record exists for this relationship.');
        }
        return $rows[0] ?? new ApplicantFamily(['applicant_id' => $applicant->id, 'office_id' => $applicant->office_id,
            'event_id' => $applicant->event_id, 'family_type' => $type]);
    }

    protected function saveRecord(RegistrationDetails $details, Applicant $applicant, ?int $detailId): BaseActiveRecord
    {
        if ($detailId !== null) {
            return parent::saveRecord($details, $applicant, $detailId);
        }
        $type = Yii::$app->request->get('type');
        if (!is_scalar($type) || !in_array((string) $type, ['1', '2', '3'], true)) {
            throw new NotFoundHttpException();
        }
        $row = $this->family($applicant, (int) $type);
        if (!$row->isNewRecord) {
            throw new ConflictHttpException('This family record already exists. Reload the form.');
        }
        return $row;
    }

    protected function savedRoute(int $id, BaseActiveRecord $detail): array
    {
        return ['index', 'id' => $id, 'type' => $detail->family_type];
    }

    protected function renderDetail(Applicant $applicant, RegistrationDetails $details, BaseActiveRecord $detail, string $page): string|Response
    {
        $this->view->params['familyType'] = (int) $detail->family_type;
        return parent::renderDetail($applicant, $details, $detail, $page);
    }
}
