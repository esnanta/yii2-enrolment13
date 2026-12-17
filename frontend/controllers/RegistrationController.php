<?php

namespace frontend\controllers;

use common\models\Applicant;
use common\models\Event;
use common\models\Registration;
use common\models\RegistrationDetails;
use common\models\RegistrationDocuments;
use DateTimeImmutable;
use DomainException;
use frontend\models\RegistrationNavigation;
use Yii;
use yii\db\StaleObjectException;
use yii\web\ConflictHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class RegistrationController extends RegistrationBaseController
{
    protected const VERBS = [
        'home' => ['GET', 'HEAD'], 'index' => ['GET', 'HEAD'], 'view' => ['GET', 'HEAD'],
        'finalize' => ['POST'], 'detail' => ['GET', 'HEAD', 'POST'],
        'print-document' => ['GET', 'HEAD'], 'print-card' => ['GET', 'HEAD'],
    ];

    public function actionHome(): string
    {
        $now = new DateTimeImmutable();
        $current = $this->currentEvent();

        return $this->render('home', [
            'currentEvent' => $current,
            'openEvent' => $current?->isRegistrationOpen($now) ? $current : null,
            'upcomingEvent' => Event::findUpcomingRegistration($now),
            'now' => $now->getTimestamp(),
        ]);
    }

    public function actionIndex(?int $id = null): string
    {
        return $this->summary($this->resolveApplicant($id));
    }

    public function actionView(int $id): string
    {
        return $this->summary($this->findOwn($id));
    }

    private function summary(?Applicant $applicant): string
    {
        $user = Yii::$app->user;
        $event = $this->currentEvent();
        $history = Applicant::find()->andWhere(['user_id' => $user->id])
            ->andFilterWhere(['<>', 'id', $applicant?->id])->with('event')->orderBy(['id' => SORT_DESC])->all();

        return $this->render('index', [
            'applications' => $history,
            'applicant' => $applicant,
            'context' => $applicant ? $this->context($applicant) : null,
            'open' => $event?->isRegistrationOpen(),
            'editable' => $applicant && Registration::canEdit($applicant, $event),
            'completeness' => $applicant ? RegistrationDetails::completeness($applicant) : null,
            'profileComplete' => $user->identity->userProfile !== null,
        ]);
    }

    /** Dispatch old detail forms and bookmarks through the entity controller's filters. */
    public function actionDetail(int $id, string $section, ?int $detailId = null): string|Response
    {
        $controller = RegistrationNavigation::DETAILS[$section] ?? throw new NotFoundHttpException();
        $action = Yii::$app->request->isPost ? 'save' : 'index';
        return Yii::$app->runAction("$controller/$action", ['id' => $id, 'detailId' => $detailId]);
    }

    public function actionPrintDocument(int $id): string
    {
        $applicant = $this->findPrintable($id);
        $grades = $applicant->getApplicantGrades()->with(['semester', 'course'])
            ->orderBy(['semester_id' => SORT_ASC, 'course_id' => SORT_ASC, 'id' => SORT_ASC])->all();
        $scores = array_filter(array_column($grades, 'grade'), 'is_numeric');

        return $this->render('print-document', $this->printIdentity($applicant) + [
            'religion' => $applicant->religion?->title,
            'families' => $applicant->getApplicantFamilies()->with('occupation')
                ->orderBy(['family_type' => SORT_ASC, 'id' => SORT_ASC])->all(),
            'grades' => $grades,
            'averageGrade' => $scores === [] ? null : array_sum($scores) / count($scores),
            'documents' => $applicant->getApplicantDocuments()->with('document')->orderBy('id')->all(),
        ]);
    }

    public function actionPrintCard(int $id): string
    {
        return $this->render('print-card', $this->printIdentity($this->findPrintable($id)));
    }

    public function actionFinalize(int $id): string|Response
    {
        $this->findOwn($id);
        try {
            $applicant = (new Registration())->finalize((int) Yii::$app->user->id, $id, $this->expectedVersion());
        } catch (DomainException | StaleObjectException $exception) {
            throw new ConflictHttpException($exception->getMessage());
        }
        if ($applicant->hasErrors()) {
            return $this->summary($applicant);
        }
        $this->flashSuccess(Yii::t('frontend', 'Registration has been finalized.'));
        return $this->redirect(['view', 'id' => $id]);
    }

    private function findPrintable(int $id): Applicant
    {
        Yii::$app->response->headers->set('Cache-Control', 'private, no-store');
        $applicant = $this->findOwn($id);
        if (!$applicant->isFinalized()) {
            throw new NotFoundHttpException();
        }
        $this->layout = 'registration-print';
        return $applicant;
    }

    private function printIdentity(Applicant $applicant): array
    {
        return [
            'applicant' => $applicant,
            'eventTitle' => $applicant->event?->title,
            'officeTitle' => $applicant->office?->title,
            'hasPortrait' => (new RegistrationDocuments())->hasPortrait($applicant->file_name),
            'schools' => $applicant->getApplicantAlmamaters()->with('educationalStage')
                ->orderBy(['educational_stage_id' => SORT_ASC, 'id' => SORT_ASC])->all(),
        ];
    }
}
