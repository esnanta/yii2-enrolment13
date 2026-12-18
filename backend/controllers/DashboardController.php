<?php

namespace backend\controllers;

use backend\models\ApplicantDashboard;
use common\base\BaseController;
use common\models\Event;
use common\models\User;
use Yii;
use yii\helpers\ArrayHelper;
use yii\web\BadRequestHttpException;
use yii\web\NotFoundHttpException;

class DashboardController extends BaseController
{
    public function actionIndex(): string
    {
        $this->checkAccess('loginToBackend');

        $events = Event::find()->orderBy(['date_start' => SORT_DESC, 'id' => SORT_DESC])->indexBy('id')->all();
        $selection = Yii::$app->request->get('event_id');
        $event = null;
        if ($selection === null) {
            foreach ($events as $candidate) {
                if ((int) $candidate->is_active === Event::IS_ACTIVE_ENABLED) {
                    $event = $candidate;
                    break;
                }
            }
        } elseif ($selection !== '') {
            $id = filter_var($selection, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
            if ($id === false) {
                throw new BadRequestHttpException(Yii::t('backend', 'Invalid event selection.'));
            }
            $event = $events[$id] ?? throw new NotFoundHttpException(Yii::t('backend', 'Event not found.'));
        }

        $dashboard = new ApplicantDashboard($event);

        return $this->render('index', [
            'counts' => $dashboard->counts(),
            'activity' => $dashboard->activity(),
            'event' => $event,
            'events' => ArrayHelper::map($events, 'id', 'title'),
            'canViewApplicants' => Yii::$app->user->can(User::ROLE_ADMINISTRATOR),
        ]);
    }
}
