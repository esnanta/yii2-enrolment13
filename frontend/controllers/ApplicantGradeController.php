<?php

namespace frontend\controllers;

use common\base\BaseActiveRecord;
use common\models\Applicant;
use common\models\ApplicantGrade;
use common\models\Registration;
use common\models\RegistrationDetails;
use DomainException;
use Yii;
use yii\data\ArrayDataProvider;
use yii\db\StaleObjectException;
use yii\web\ConflictHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class ApplicantGradeController extends ApplicantDetailController
{
    protected const SECTION = 'grade';
    protected const VERBS = parent::VERBS + ['initialize' => ['POST']];

    public function actionIndex(?int $id = null, ?int $detailId = null, ?int $courseId = null): string|Response
    {
        $applicant = $this->resolveApplicant($id);
        if (!$applicant) {
            return $this->redirect(['/applicant/index']);
        }
        if ($detailId !== null) {
            return parent::actionIndex($id, $detailId);
        }
        $details = new RegistrationDetails(static::SECTION);
        $options = $details->options();
        $courseId ??= array_key_first($options['course_id']);
        $courseId = $courseId === null ? null : (int) $courseId;
        if ($courseId !== null && !array_key_exists($courseId, $options['course_id'])) {
            throw new NotFoundHttpException();
        }
        $rows = [];
        foreach ($details->rows($applicant) as $row) {
            if ((int) $row->course_id !== $courseId) {
                continue;
            }
            if (isset($rows[$row->semester_id])) {
                throw new ConflictHttpException('Duplicate registration grade records require administrative review.');
            }
            $rows[$row->semester_id] = $row;
        }
        $ordered = [];
        foreach ($options['semester_id'] as $semesterId => $label) {
            if (isset($rows[$semesterId])) {
                $ordered[] = $rows[$semesterId];
            }
        }
        $this->view->params['gradeCourseId'] = $courseId;
        return $this->render('index', [
            'applicant' => $applicant,
            'context' => $this->context($applicant),
            'editable' => Registration::canEdit($applicant, $this->currentEvent()),
            'options' => $options,
            'courseId' => $courseId,
            'missing' => $courseId !== null && count($ordered) < count($options['semester_id']),
            'dataProvider' => new ArrayDataProvider([
                'allModels' => $ordered, 'key' => 'id', 'sort' => false,
                'pagination' => ['pageSize' => 20],
            ]),
        ]);
    }

    public function actionCreate(int $id): string|Response
    {
        $this->findOwn($id);
        return $this->redirect(['index', 'id' => $id]);
    }

    public function actionInitialize(int $id, ?int $courseId = null): Response
    {
        $this->findOwn($id);
        if ($courseId !== null && !array_key_exists($courseId, (new RegistrationDetails(static::SECTION))->options()['course_id'])) {
            throw new NotFoundHttpException();
        }
        try {
            $inserted = (new Registration())->initializeGrades((int) Yii::$app->user->id, $id, $this->expectedVersion());
        } catch (DomainException | StaleObjectException $exception) {
            throw new ConflictHttpException($exception->getMessage());
        }
        if ($inserted > 0) {
            $this->flashSuccess(Yii::t('frontend', 'Registration details saved.'));
        }
        return $this->redirect(['index', 'id' => $id, 'courseId' => $courseId]);
    }

    protected function saveRecord(RegistrationDetails $details, Applicant $applicant, ?int $detailId): BaseActiveRecord
    {
        if ($detailId === null) {
            throw new NotFoundHttpException();
        }
        $row = parent::saveRecord($details, $applicant, $detailId);
        if (ApplicantGrade::find()->andWhere(['applicant_id' => $applicant->id,
            'course_id' => $row->course_id, 'semester_id' => $row->semester_id])->count() > 1) {
            throw new ConflictHttpException('Duplicate registration grade records require administrative review.');
        }
        return $row;
    }

    protected function savedRoute(int $id, BaseActiveRecord $detail): array
    {
        return ['index', 'id' => $id, 'courseId' => $detail->course_id];
    }

    protected function renderDetail(Applicant $applicant, RegistrationDetails $details, BaseActiveRecord $detail, string $page): string|Response
    {
        $this->view->params['gradeCourseId'] = (int) $detail->course_id;
        return parent::renderDetail($applicant, $details, $detail, $page);
    }
}
