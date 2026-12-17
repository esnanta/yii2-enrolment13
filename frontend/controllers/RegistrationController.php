<?php

namespace frontend\controllers;

use common\base\BaseActiveRecord;
use common\models\Applicant;
use common\models\ApplicantDocument;
use common\models\Event;
use common\models\Registration;
use common\models\RegistrationDetails;
use common\models\RegistrationDocuments;
use DateTimeImmutable;
use DomainException;
use Yii;
use yii\db\StaleObjectException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\BadRequestHttpException;
use yii\web\ConflictHttpException;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\web\UploadedFile;

class RegistrationController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'except' => ['home'],
                'rules' => [['allow' => true, 'roles' => ['@']]],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'home' => ['GET', 'HEAD'], 'index' => ['GET', 'HEAD'], 'view' => ['GET', 'HEAD'],
                    'start' => ['POST'], 'update' => ['POST'], 'finalize' => ['POST'],
                    'upload-portrait' => ['POST'], 'portrait' => ['GET', 'HEAD'],
                    'detail' => ['GET', 'HEAD', 'POST'], 'download' => ['GET', 'HEAD'],
                    'print-document' => ['GET', 'HEAD'], 'print-card' => ['GET', 'HEAD'],
                ],
            ],
        ];
    }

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

    public function actionIndex(): string
    {
        return $this->render('index', [
            'event' => $this->currentEvent(),
            'applications' => Applicant::find()->andWhere(['user_id' => Yii::$app->user->id])
                ->with('event')->orderBy(['id' => SORT_DESC])->all(),
        ]);
    }

    public function actionStart(): Response
    {
        $eventId = filter_var(Yii::$app->request->post('eventId'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($eventId === false) {
            throw new BadRequestHttpException();
        }

        try {
            $applicant = (new Registration())->start(Yii::$app->user->identity, $eventId);
        } catch (DomainException $exception) {
            throw new ConflictHttpException($exception->getMessage());
        }
        return $this->redirect(['view', 'id' => $applicant->id]);
    }

    public function actionView(int $id): string
    {
        return $this->renderApplication($this->findOwn($id));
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

    public function actionUpdate(int $id): string|Response
    {
        $this->findOwn($id);
        $version = $this->expectedVersion();
        $input = Yii::$app->request->post('Applicant');
        if (!is_array($input)) {
            throw new BadRequestHttpException();
        }
        try {
            $applicant = (new Registration())->updateDraft((int) Yii::$app->user->id, $id, $version, $input);
        } catch (DomainException | StaleObjectException $exception) {
            throw new ConflictHttpException($exception->getMessage());
        }
        if ($applicant->hasErrors()) {
            return $this->renderApplication($applicant);
        }
        return $this->redirect(['view', 'id' => $id]);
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
            return $this->renderApplication($applicant);
        }
        return $this->redirect(['view', 'id' => $id]);
    }

    public function actionUploadPortrait(int $id): string|Response
    {
        $this->findOwn($id);
        try {
            $applicant = (new Registration())->savePortrait(
                (int) Yii::$app->user->id,
                $id,
                $this->expectedVersion(),
                UploadedFile::getInstanceByName('portrait'),
            );
        } catch (DomainException | StaleObjectException $exception) {
            throw new ConflictHttpException($exception->getMessage());
        }
        return $applicant->hasErrors() ? $this->renderApplication($applicant) : $this->redirect(['view', 'id' => $id]);
    }

    public function actionPortrait(int $id): Response
    {
        $applicant = $this->findOwn($id);
        $stream = RegistrationDocuments::isPortrait($applicant->file_name)
            ? (new RegistrationDocuments())->stream($applicant->file_name) : null;
        if ($stream === null) {
            throw new NotFoundHttpException();
        }
        Yii::$app->response->headers->set('Cache-Control', 'private, no-store');
        return Yii::$app->response->sendStreamAsFile($stream, 'portrait.jpg', ['mimeType' => 'image/jpeg', 'inline' => true]);
    }

    public function actionDetail(int $id, string $section, ?int $detailId = null): string|Response
    {
        $applicant = $this->findOwn($id);
        $sections = RegistrationDetails::sections();
        if (!isset($sections[$section])) {
            throw new NotFoundHttpException();
        }
        $details = new RegistrationDetails($section);
        $detail = $details->record($applicant, $detailId) ?? throw new NotFoundHttpException();
        $request = Yii::$app->request;

        if ($request->isPost) {
            $input = $request->post($detail->formName());
            if (!is_array($input)) {
                throw new BadRequestHttpException();
            }
            $detailVersion = $detailId === null ? null : $this->expectedVersion('detailVersion');
            $documentStorage = new RegistrationDocuments();
            $upload = $section === 'document' ? UploadedFile::getInstanceByName('attachment') : null;
            $newPath = null;
            $previousPath = null;
            $committed = false;

            try {
                $detail = (new Registration())->changeDetails((int) Yii::$app->user->id, $id, $this->expectedVersion(),
                    static function (Applicant $locked) use ($details, $detailId, $detailVersion, $input, $section,
                        $documentStorage, $upload, &$newPath, &$previousPath): BaseActiveRecord {
                        $row = $details->record($locked, $detailId) ?? throw new NotFoundHttpException();
                        if ($detailId !== null && !$row->matchesLockVersion($detailVersion)) {
                            throw new StaleObjectException(Yii::t('frontend', 'This data changed after the form was opened.'));
                        }
                        if (!$details->validate($row, $input)) {
                            return $row;
                        }
                        if ($section === 'document') {
                            if ($upload === null && !$row->file_name) {
                                $row->addError('file_name', Yii::t('frontend', 'Select a document to upload.'));
                                return $row;
                            }
                            if ($upload !== null) {
                                try {
                                    $newPath = $documentStorage->store($upload);
                                } catch (DomainException $exception) {
                                    $row->addError('file_name', $exception->getMessage());
                                    return $row;
                                }
                                $previousPath = $row->file_name;
                                $row->file_name = $newPath;
                                $row->document_status = ApplicantDocument::STATUS_UPLOADED;
                                $row->quantity = 1;
                            }
                        }
                        if (!$row->save(false)) {
                            throw new DomainException(Yii::t('frontend', 'Registration details could not be saved.'));
                        }
                        return $row;
                    });
                $committed = !$detail->hasErrors();
                if ($committed) {
                    $documentStorage->removeUnused($previousPath);
                    return $this->redirect(['detail', 'id' => $id, 'section' => $section]);
                }
            } catch (DomainException | StaleObjectException $exception) {
                throw new ConflictHttpException($exception->getMessage());
            } finally {
                if (!$committed) {
                    $documentStorage->removeUnused($newPath);
                }
            }
        }

        return $this->render('detail', [
            'applicant' => $applicant,
            'detail' => $detail,
            'rows' => $details->rows($applicant),
            'fields' => $details->fields(),
            'summaryFields' => $details->summaryFields(),
            'options' => $details->options(),
            'section' => $section,
            'title' => $sections[$section],
            'editable' => $this->canEdit($applicant),
        ]);
    }

    public function actionDownload(int $id, int $detailId): Response
    {
        $row = (new RegistrationDetails('document'))->record($this->findOwn($id), $detailId);
        $stream = (new RegistrationDocuments())->stream($row?->file_name);
        if ($stream === null) {
            throw new NotFoundHttpException();
        }
        Yii::$app->response->headers->set('Cache-Control', 'private, no-store');
        return Yii::$app->response->sendStreamAsFile($stream, basename($row->file_name), [
            'mimeType' => 'application/octet-stream',
        ]);
    }

    private function currentEvent(): ?Event
    {
        try {
            return Event::findCurrent();
        } catch (DomainException $exception) {
            Yii::warning($exception->getMessage(), __METHOD__);
            return null;
        }
    }

    private function findOwn(int $id): Applicant
    {
        return Registration::owned((int) Yii::$app->user->id, $id) ?? throw new NotFoundHttpException();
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

    private function expectedVersion(string $field = 'expectedVersion'): int
    {
        $version = Yii::$app->request->post($field);
        if (!BaseActiveRecord::isValidLockVersion($version)) {
            throw new BadRequestHttpException();
        }
        return (int) $version;
    }

    private function renderApplication(Applicant $applicant): string
    {
        return $this->render('view', [
            'applicant' => $applicant,
            'editable' => $this->canEdit($applicant),
            'hasPortrait' => (new RegistrationDocuments())->hasPortrait($applicant->file_name),
            'completeness' => RegistrationDetails::completeness($applicant),
        ]);
    }

    private function canEdit(Applicant $applicant): bool
    {
        $event = $this->currentEvent();
        return !$applicant->isFinalized() && $event?->isRegistrationOpen()
            && (int) $event->id === (int) $applicant->event_id;
    }
}
