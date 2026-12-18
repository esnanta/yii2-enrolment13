<?php

namespace frontend\models;

use common\models\Event;
use common\models\Registration;
use common\models\RegistrationDetails;
use common\models\User;
use DomainException;
use frontend\controllers\RegistrationBaseController;
use Yii;
use yii\base\ActionEvent;

final class RegistrationNavigation
{
    public const DETAILS = [
        'family' => 'applicant-family',
        'school' => 'applicant-almamater',
        'grade' => 'applicant-grade',
        'document' => 'applicant-document',
    ];

    public static function prepare(ActionEvent $event): void
    {
        $user = Yii::$app->user;
        if ($user->isGuest) {
            return;
        }
        $view = Yii::$app->view;
        $view->params['showBackend'] = $user->can(User::ROLE_ADMINISTRATOR);
        $controller = $event->action->controller;
        // Registration pages set their own verified context before rendering.
        if ($controller instanceof RegistrationBaseController && $event->action->id !== 'home') {
            return;
        }
        try {
            $id = $controller->uniqueId === 'user/default' ? Yii::$app->request->get('registrationId') : null;
            if (is_string($id) && ctype_digit($id)) {
                $view->params['registrationId'] = Registration::owned((int) $user->id, (int) $id)?->id;
            } elseif ($current = Event::findCurrent()) {
                $view->params['registrationId'] = Registration::forEvent((int) $user->id, (int) $current->id)?->id;
            }
        } catch (DomainException $exception) {
            Yii::warning($exception->getMessage(), __METHOD__);
        }
    }

    public static function links(?int $id): array
    {
        $params = $id === null ? [] : ['id' => $id];
        $links = [
            'profile' => [Yii::t('frontend', 'Profile'), ['/user/default/index', 'registrationId' => $id]],
            'applicant' => [Yii::t('frontend', 'Applicant'), ['/applicant/index'] + $params],
        ];
        foreach (RegistrationDetails::sections() as $key => $label) {
            $links[$key] = [$label, $id === null ? null : ['/' . self::DETAILS[$key] . '/index'] + $params];
        }
        $links['grade'][2] = $id === null ? [] : (new RegistrationDetails('grade'))->options()['course_id'];
        $links['summary'] = [Yii::t('frontend', 'Summary'), ['/registration/index'] + $params];
        return $links;
    }
}
