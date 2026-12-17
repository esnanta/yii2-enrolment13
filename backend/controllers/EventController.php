<?php

namespace backend\controllers;

use backend\models\EventScheduleForm;
use common\base\BaseController;
use common\models\Event;
use common\models\User;
use DomainException;
use Yii;
use yii\data\ActiveDataProvider;
use yii\db\StaleObjectException;
use yii\filters\VerbFilter;
use yii\web\ConflictHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class EventController extends BaseController
{
    public function behaviors(): array
    {
        return ['verbs' => [
            'class' => VerbFilter::class,
            'actions' => ['activate' => ['POST'], 'deactivate' => ['POST']],
        ]];
    }

    public function actionIndex(): string
    {
        $this->checkAccess(User::ROLE_ADMINISTRATOR);
        return $this->render('index', ['provider' => new ActiveDataProvider([
            'query' => Event::find(),
            'sort' => ['defaultOrder' => ['is_active' => SORT_DESC, 'date_start' => SORT_DESC]],
        ])]);
    }

    public function actionCreate(): string|Response
    {
        $this->checkAccess(User::ROLE_ADMINISTRATOR);
        return $this->edit(new Event());
    }

    public function actionView(int $id): string
    {
        $this->checkAccess(User::ROLE_ADMINISTRATOR);
        $event = $this->findEvent($id);

        return $this->render('view', [
            'event' => $event,
            'schedule' => EventScheduleForm::fromEvent($event),
            'hasApplicants' => $event->hasApplicants(),
        ]);
    }

    public function actionUpdate(int $id): string|Response
    {
        $this->checkAccess(User::ROLE_ADMINISTRATOR);
        return $this->edit($this->findEvent($id));
    }

    public function actionActivate(int $id): Response
    {
        return $this->setActive($id, true);
    }

    public function actionDeactivate(int $id): Response
    {
        return $this->setActive($id, false);
    }

    public function actionDelete(int $id): Response
    {
        $this->checkAccess(User::ROLE_ADMINISTRATOR);
        $event = $this->findEvent($id);
        $this->requireExpectedVersion($event, Yii::$app->request->post('expectedVersion'));
        try {
            if ($event->delete() !== 1) {
                throw new ConflictHttpException(
                    Yii::t('backend', 'Only inactive events without applicant history can be deleted. Reload the page.')
                );
            }
        } catch (DomainException | StaleObjectException $exception) {
            throw new ConflictHttpException($exception->getMessage());
        }

        $this->flashSuccess(Yii::t('backend', 'Event deleted.'));
        return $this->redirect(['index']);
    }

    private function setActive(int $id, bool $active): Response
    {
        $this->checkAccess(User::ROLE_ADMINISTRATOR);
        $event = $this->findEvent($id);
        $version = $this->requireExpectedVersion($event, Yii::$app->request->post('expectedVersion'));
        try {
            if ($active) {
                $event->activate($version);
            } else {
                $event->deactivate($version);
            }
        } catch (DomainException | StaleObjectException $exception) {
            throw new ConflictHttpException($exception->getMessage());
        }
        $this->flashSuccess(Yii::t('backend', 'Event status saved.'));
        return $this->redirect(['index']);
    }

    private function edit(Event $event): string|Response
    {
        $form = EventScheduleForm::fromEvent($event);
        $request = Yii::$app->request;
        if ($request->isPost && $form->load($request->post())) {
            if (!$event->isNewRecord) {
                $this->requireExpectedVersion($event, $request->post('expectedVersion'));
            }
            try {
                if (Event::withRegistrationLock(fn (): bool => $form->save($event))) {
                    $this->flashSuccess(Yii::t('backend', 'Event schedule saved.'));
                    return $this->redirect(['index']);
                }
            } catch (DomainException | StaleObjectException $exception) {
                throw new ConflictHttpException($exception->getMessage());
            }
        }
        return $this->render('form', ['event' => $event, 'model' => $form]);
    }

    private function findEvent(int $id): Event
    {
        return Event::findOne($id) ?? throw new NotFoundHttpException();
    }
}
