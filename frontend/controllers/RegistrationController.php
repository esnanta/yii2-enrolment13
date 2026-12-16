<?php

namespace frontend\controllers;

use common\base\BaseActiveRecord;
use common\models\Applicant;
use common\models\Event;
use common\models\Registration;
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
                ],
            ],
        ];
    }

    public function actionHome(): string
    {
        return $this->render('home', ['event' => $this->currentEvent()]);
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

    private function expectedVersion(): int
    {
        $version = Yii::$app->request->post('expectedVersion');
        if (!BaseActiveRecord::isValidLockVersion($version)) {
            throw new BadRequestHttpException();
        }
        return (int) $version;
    }

    private function renderApplication(Applicant $applicant): string
    {
        $event = $this->currentEvent();
        return $this->render('view', [
            'applicant' => $applicant,
            'editable' => !$applicant->isFinalized() && $event?->isRegistrationOpen()
                && (int) $event->id === (int) $applicant->event_id,
        ]);
    }
}
