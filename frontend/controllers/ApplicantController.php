<?php

namespace frontend\controllers;

use common\models\Applicant;
use common\models\Registration;
use common\models\RegistrationDocuments;
use common\models\Religion;
use yii\helpers\ArrayHelper;
use DomainException;
use Yii;
use yii\db\StaleObjectException;
use yii\web\BadRequestHttpException;
use yii\web\ConflictHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\web\UploadedFile;

class ApplicantController extends RegistrationBaseController
{
    protected const VERBS = [
        'index' => ['GET', 'HEAD'], 'start' => ['POST'], 'update' => ['POST'],
        'upload-portrait' => ['POST'], 'portrait' => ['GET', 'HEAD'],
    ];

    public function actionIndex(?int $id = null): string
    {
        $applicant = $this->resolveApplicant($id);
        if (!$applicant) {
            $applicant = new Applicant(['user_id' => Yii::$app->user->id, 'email' => Yii::$app->user->identity->email]);
        }
        return $this->renderApplication($applicant);
    }

    private function renderApplication(Applicant $applicant): string
    {
        $applicant->scenario = Applicant::SCENARIO_REGISTRATION;
        $event = $this->currentEvent();
        $new = $applicant->isNewRecord;
        $editable = $new ? (bool) $event?->isRegistrationOpen() : Registration::canEdit($applicant, $event);
        return $this->render('index', [
            'applicant' => $applicant,
            'context' => $new ? null : $this->context($applicant),
            'editable' => $editable,
            'users' => [Yii::$app->user->id => Yii::$app->user->identity->username],
            'events' => $editable ? [$event->id => $event->title] : [],
            'religions' => ArrayHelper::map(Religion::find()->orderBy(['title' => SORT_ASC, 'id' => SORT_ASC])->all(), 'id', 'title'),
            'hasPortrait' => !$new && (new RegistrationDocuments())->hasPortrait($applicant->file_name),
        ]);
    }

    public function actionStart(): string|Response
    {
        $request = Yii::$app->request;
        $input = $request->post('Applicant') === null ? null : $this->formInput('Applicant');
        $value = $input === null ? $request->post('eventId') : ($input['event_id'] ?? null);
        $eventId = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        if ($eventId === false) {
            throw new BadRequestHttpException();
        }

        try {
            $applicant = (new Registration())->start(Yii::$app->user->identity, $eventId, $input, UploadedFile::getInstanceByName('portrait'));
        } catch (DomainException $exception) {
            throw new ConflictHttpException($exception->getMessage());
        }
        if ($applicant->hasErrors()) {
            return $this->renderApplication($applicant);
        }
        if ($applicant->isNewRecord) {
            return $this->redirect(['index']);
        }
        if ($input !== null) {
            $this->flashSuccess(Yii::t('frontend', 'Draft saved.'));
        }
        return $this->redirect(['index', 'id' => $applicant->id]);
    }

    public function actionUpdate(int $id): string|Response
    {
        $this->findOwn($id);
        $version = $this->expectedVersion();
        $input = $this->formInput('Applicant');
        try {
            $applicant = (new Registration())->updateDraft((int) Yii::$app->user->id, $id, $version, $input, UploadedFile::getInstanceByName('portrait'));
        } catch (DomainException | StaleObjectException $exception) {
            throw new ConflictHttpException($exception->getMessage());
        }
        if ($applicant->hasErrors()) {
            return $this->renderApplication($applicant);
        }
        $this->flashSuccess(Yii::t('frontend', 'Draft saved.'));
        return $this->redirect(['index', 'id' => $id]);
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
        if ($applicant->hasErrors()) {
            return $this->renderApplication($applicant);
        }
        $this->flashSuccess(Yii::t('frontend', 'Photo saved.'));
        return $this->redirect(['index', 'id' => $id]);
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
}
