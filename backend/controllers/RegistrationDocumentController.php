<?php

namespace backend\controllers;

use common\base\BaseController;
use common\models\Applicant;
use common\models\ApplicantDocument;
use common\models\RegistrationDocuments;
use Yii;
use yii\filters\VerbFilter;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class RegistrationDocumentController extends BaseController
{
    public function behaviors(): array
    {
        return ['verbs' => ['class' => VerbFilter::class, 'actions' => ['download' => ['GET', 'HEAD']]]];
    }

    public function actionDownload(int $id): Response
    {
        $this->checkAccess('applicantDocument.view');
        $document = ApplicantDocument::findOne($id);
        if ($document === null || !Applicant::find()->byId((int) $document->applicant_id)->exists()) {
            throw new NotFoundHttpException();
        }
        $this->checkAccess('applicantDocument.view', $document);
        $stream = (new RegistrationDocuments())->stream($document->file_name);
        if ($stream === null) {
            throw new NotFoundHttpException();
        }
        Yii::$app->response->headers->set('Cache-Control', 'private, no-store');
        return Yii::$app->response->sendStreamAsFile($stream, basename($document->file_name), [
            'mimeType' => 'application/octet-stream',
        ]);
    }
}
