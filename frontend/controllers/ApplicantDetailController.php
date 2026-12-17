<?php

namespace frontend\controllers;

use common\base\BaseActiveRecord;
use common\models\Applicant;
use common\models\Registration;
use common\models\RegistrationDetails;
use DomainException;
use Yii;
use yii\db\StaleObjectException;
use yii\web\ConflictHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

abstract class ApplicantDetailController extends RegistrationBaseController
{
    protected const VERBS = ['index' => ['GET', 'HEAD'], 'save' => ['POST']];
    protected const SECTION = '';

    public function actionIndex(?int $id = null, ?int $detailId = null): string|Response
    {
        $applicant = $this->resolveApplicant($id);
        if (!$applicant) {
            return $this->redirect(['/applicant/index']);
        }
        $details = new RegistrationDetails(static::SECTION);
        $detail = $details->record($applicant, $detailId) ?? throw new NotFoundHttpException();
        return $this->renderDetail($applicant, $details, $detail);
    }

    public function actionSave(int $id, ?int $detailId = null): string|Response
    {
        $applicant = $this->findOwn($id);
        $details = new RegistrationDetails(static::SECTION);
        $detail = $details->record($applicant, $detailId) ?? throw new NotFoundHttpException();
        $input = $this->formInput($detail->formName());
        $detailVersion = $detailId === null ? null : $this->expectedVersion('detailVersion');
        try {
            $detail = (new Registration())->changeDetails(
                (int) Yii::$app->user->id,
                $id,
                $this->expectedVersion(),
                function (Applicant $locked) use ($details, $detailId, $detailVersion, $input): BaseActiveRecord {
                    $row = $details->record($locked, $detailId) ?? throw new NotFoundHttpException();
                    if ($detailId !== null && !$row->matchesLockVersion($detailVersion)) {
                        throw new StaleObjectException(Yii::t('frontend', 'This data changed after the form was opened.'));
                    }
                    if ($details->validate($row, $input)) {
                        $this->saveValidated($row);
                    }
                    return $row;
                }
            );
        } catch (DomainException | StaleObjectException $exception) {
            throw new ConflictHttpException($exception->getMessage());
        }
        if ($detail->hasErrors()) {
            return $this->renderDetail($applicant, $details, $detail);
        }
        $this->flashSuccess(Yii::t('frontend', 'Registration details saved.'));
        return $this->redirect(['index', 'id' => $id]);
    }

    protected function saveValidated(BaseActiveRecord $row): void
    {
        if (!$row->save(false)) {
            throw new DomainException(Yii::t('frontend', 'Registration details could not be saved.'));
        }
    }

    private function renderDetail(Applicant $applicant, RegistrationDetails $details, BaseActiveRecord $detail): string
    {
        return $this->render('index', [
            'context' => $this->context($applicant),
            'applicant' => $applicant,
            'detail' => $detail,
            'rows' => $details->rows($applicant),
            'fields' => $details->fields(),
            'summaryFields' => $details->summaryFields(),
            'options' => $details->options(),
            'title' => RegistrationDetails::sections()[static::SECTION],
            'editable' => Registration::canEdit($applicant, $this->currentEvent()),
        ]);
    }
}
