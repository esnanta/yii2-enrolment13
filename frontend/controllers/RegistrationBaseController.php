<?php

namespace frontend\controllers;

use common\base\BaseActiveRecord;
use common\base\BaseController;
use common\models\Applicant;
use common\models\Event;
use common\models\Registration;
use DomainException;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\BadRequestHttpException;
use yii\web\ConflictHttpException;
use yii\web\NotFoundHttpException;

abstract class RegistrationBaseController extends BaseController
{
    protected const VERBS = [];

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
                'actions' => static::VERBS,
            ],
        ];
    }

    protected function resolveApplicant(?int $id): ?Applicant
    {
        if ($id !== null) {
            return $this->findOwn($id);
        }
        $event = $this->currentEvent();
        try {
            return $event ? Registration::forEvent((int) Yii::$app->user->id, (int) $event->id) : null;
        } catch (DomainException $exception) {
            throw new ConflictHttpException($exception->getMessage());
        }
    }

    protected function context(Applicant $applicant): array
    {
        $this->view->params['registrationId'] = $applicant->id;
        return [
            'applicantName' => $applicant->title ?: Yii::t('frontend', 'Applicant'),
            'eventTitle' => $applicant->event?->title,
        ];
    }

    protected function currentEvent(): ?Event
    {
        try {
            return Event::findCurrent();
        } catch (DomainException $exception) {
            Yii::warning($exception->getMessage(), __METHOD__);
            return null;
        }
    }

    protected function findOwn(int $id): Applicant
    {
        return Registration::owned((int) Yii::$app->user->id, $id) ?? throw new NotFoundHttpException();
    }

    protected function formInput(string $name): array
    {
        $input = Yii::$app->request->post($name);
        if (!is_array($input) || array_filter($input, 'is_array')) {
            throw new BadRequestHttpException();
        }
        return $input;
    }

    protected function expectedVersion(string $field = 'expectedVersion'): int
    {
        $version = Yii::$app->request->post($field);
        if (!BaseActiveRecord::isValidLockVersion($version)) {
            throw new BadRequestHttpException();
        }
        return (int) $version;
    }
}
