<?php

namespace backend\controllers;

use backend\components\ApplicantReportWorkbook;
use backend\models\ApplicantReport;
use common\base\BaseController;
use common\models\Event;
use common\models\User;
use DomainException;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\BadRequestHttpException;
use yii\web\Response;
use yii\web\UnprocessableEntityHttpException;

final class ApplicantReportController extends BaseController
{
    public function behaviors(): array
    {
        return ['verbs' => ['class' => VerbFilter::class, 'actions' => ['download' => ['POST']]]];
    }

    public function actionIndex(): string
    {
        $this->checkAccess(User::ROLE_ADMINISTRATOR);
        $report = $this->report(Yii::$app->request->queryParams);
        $provider = new ActiveDataProvider([
            'query' => $report->query()->with('event')->orderBy([
                'applicant.record_number' => SORT_ASC, 'applicant.id' => SORT_ASC,
            ]),
            'sort' => false,
        ]);

        return $this->render('index', [
            'report' => $report,
            'events' => ArrayHelper::map(Event::find()->select(['id', 'title'])
                ->orderBy(['date_start' => SORT_DESC, 'id' => SORT_DESC])->asArray()->all(), 'id', 'title'),
            'provider' => $provider,
            'dimensions' => $report->hasErrors() ? null : $report->dimensions($provider->getTotalCount()),
        ]);
    }

    public function actionDownload(): Response
    {
        $this->checkAccess(User::ROLE_ADMINISTRATOR);
        $report = $this->report(Yii::$app->request->post(), requireFilters: true);
        $query = $report->query();
        if ($report->hasErrors()) {
            throw new BadRequestHttpException(Yii::t('backend', 'Invalid report filters.'));
        }

        try {
            $stream = (new ApplicantReportWorkbook())->stream($report, $query);
        } catch (DomainException $exception) {
            throw new UnprocessableEntityHttpException(
                Yii::t('backend', 'No applicants found or export limit exceeded. Check the filters again.'),
                0,
                $exception,
            );
        }
        return Yii::$app->response->sendStreamAsFile($stream, 'applicants.xlsx', [
            'mimeType' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    private function report(array $params, bool $requireFilters = false): ApplicantReport
    {
        Yii::$app->response->headers->set('Cache-Control', 'private, no-store');
        Yii::$app->response->headers->set('Referrer-Policy', 'no-referrer');
        $report = new ApplicantReport();
        if (array_key_exists($report->formName(), $params)) {
            if (!is_array($params[$report->formName()])) {
                throw new BadRequestHttpException(Yii::t('backend', 'Invalid report filters.'));
            }
            $report->load($params);
        } elseif ($requireFilters) {
            throw new BadRequestHttpException(Yii::t('backend', 'Invalid report filters.'));
        } else {
            $report->event_id = Event::find()->select('id')->andWhere(['is_active' => Event::IS_ACTIVE_ENABLED])
                ->orderBy(['date_start' => SORT_DESC, 'id' => SORT_DESC])->scalar() ?: null;
        }
        return $report;
    }
}
