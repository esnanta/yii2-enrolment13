<?php

namespace frontend\controllers;

use common\base\BaseActiveRecord;
use common\models\Applicant;
use common\models\Registration;
use common\models\RegistrationDetails;
use DomainException;
use Yii;
use yii\data\ArrayDataProvider;
use yii\db\StaleObjectException;
use yii\web\ConflictHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

abstract class ApplicantDetailController extends RegistrationBaseController
{
    protected const VERBS = [
        'index' => ['GET', 'HEAD'], 'create' => ['GET', 'HEAD'], 'update' => ['GET', 'HEAD'],
        'view' => ['GET', 'HEAD'], 'save' => ['POST'],
    ];
    protected const SECTION = '';

    public function actionIndex(?int $id = null, ?int $detailId = null): string|Response
    {
        $applicant = $this->resolveApplicant($id);
        if (!$applicant) {
            return $this->redirect(['/applicant/index']);
        }
        $details = new RegistrationDetails(static::SECTION);
        $editable = Registration::canEdit($applicant, $this->currentEvent());
        if ($detailId !== null) {
            // Old bookmarks opened the selected row directly on the list.
            $details->record($applicant, $detailId) ?? throw new NotFoundHttpException();
            return $this->redirect([$editable ? 'update' : 'view', 'id' => $applicant->id, 'detailId' => $detailId]);
        }
        return $this->render('index', [
            'applicant' => $applicant,
            'context' => $this->context($applicant),
            'editable' => $editable,
            'options' => $details->options(),
            'dataProvider' => new ArrayDataProvider([
                'allModels' => $details->rows($applicant),
                'key' => 'id',
                'sort' => false,
                'pagination' => ['pageSize' => 20],
            ]),
        ]);
    }

    public function actionCreate(int $id): string|Response
    {
        return $this->openRecord($id, null, 'create');
    }

    public function actionUpdate(int $id, int $detailId): string|Response
    {
        return $this->openRecord($id, $detailId, 'update');
    }

    public function actionView(int $id, int $detailId): string|Response
    {
        return $this->openRecord($id, $detailId, 'view');
    }

    private function openRecord(int $id, ?int $detailId, string $page): string|Response
    {
        $applicant = $this->findOwn($id);
        $details = new RegistrationDetails(static::SECTION);
        $detail = $details->record($applicant, $detailId) ?? throw new NotFoundHttpException();
        return $this->renderDetail($applicant, $details, $detail, $page);
    }

    public function actionSave(int $id, ?int $detailId = null): string|Response
    {
        $applicant = $this->findOwn($id);
        $details = new RegistrationDetails(static::SECTION);
        $detail = $this->saveRecord($details, $applicant, $detailId);
        $input = $this->formInput($detail->formName());
        $detailVersion = $detailId === null ? null : $this->expectedVersion('detailVersion');
        try {
            $detail = (new Registration())->changeDetails(
                (int) Yii::$app->user->id,
                $id,
                $this->expectedVersion(),
                function (Applicant $locked) use ($details, $detailId, $detailVersion, $input): BaseActiveRecord {
                    $row = $this->saveRecord($details, $locked, $detailId);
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
            return $this->renderDetail($applicant, $details, $detail, $detailId === null ? 'create' : 'update');
        }
        $this->flashSuccess(Yii::t('frontend', 'Registration details saved.'));
        return $this->redirect($this->savedRoute($id, $detail));
    }

    protected function saveRecord(RegistrationDetails $details, Applicant $applicant, ?int $detailId): BaseActiveRecord
    {
        return $details->record($applicant, $detailId) ?? throw new NotFoundHttpException();
    }

    protected function savedRoute(int $id, BaseActiveRecord $detail): array
    {
        return ['index', 'id' => $id];
    }

    protected function saveValidated(BaseActiveRecord $row): void
    {
        if (!$row->save(false)) {
            throw new DomainException(Yii::t('frontend', 'Registration details could not be saved.'));
        }
    }

    protected function renderDetail(
        Applicant $applicant,
        RegistrationDetails $details,
        BaseActiveRecord $detail,
        string $page
    ): string|Response {
        $editable = Registration::canEdit($applicant, $this->currentEvent());
        if (!$editable && $page !== 'view') {
            return $this->redirect($detail->isNewRecord
                ? ['index', 'id' => $applicant->id]
                : ['view', 'id' => $applicant->id, 'detailId' => $detail->id]);
        }
        return $this->render($page, [
            'context' => $this->context($applicant),
            'applicant' => $applicant,
            'detail' => $detail,
            'options' => $details->options(),
            'editable' => $editable,
        ]);
    }
}
