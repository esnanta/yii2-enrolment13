<?php

namespace frontend\controllers;

use common\base\BaseActiveRecord;
use common\models\ApplicantDocument;
use common\models\RegistrationDetails;
use common\models\RegistrationDocuments;
use DomainException;
use Yii;
use yii\web\NotFoundHttpException;
use yii\web\Response;
use yii\web\UploadedFile;

class ApplicantDocumentController extends ApplicantDetailController
{
    protected const SECTION = 'document';

    protected const VERBS = parent::VERBS + ['download' => ['GET', 'HEAD']];

    private ?string $uploadedPath = null;
    private ?string $previousPath = null;

    public function actionSave(int $id, ?int $detailId = null): string|Response
    {
        try {
            return parent::actionSave($id, $detailId);
        } finally {
            // After commit or rollback, storage checks which file is still referenced.
            if ($this->uploadedPath !== null) {
                $storage = new RegistrationDocuments();
                $storage->removeUnused($this->previousPath);
                $storage->removeUnused($this->uploadedPath);
            }
        }
    }

    protected function saveValidated(BaseActiveRecord $row): void
    {
        /** @var ApplicantDocument $row */
        $upload = UploadedFile::getInstanceByName('attachment');
        if ($upload === null && !$row->file_name) {
            $row->addError('file_name', Yii::t('frontend', 'Select a document to upload.'));
            return;
        }
        if ($upload !== null) {
            try {
                $this->uploadedPath = (new RegistrationDocuments())->store($upload);
            } catch (DomainException $exception) {
                $row->addError('file_name', $exception->getMessage());
                return;
            }
            $this->previousPath = $row->file_name;
            $row->file_name = $this->uploadedPath;
            $row->document_status = ApplicantDocument::STATUS_UPLOADED;
            $row->quantity = 1;
        }
        parent::saveValidated($row);
    }

    public function actionDownload(int $id, int $detailId): Response
    {
        $row = (new RegistrationDetails(self::SECTION))->record($this->findOwn($id), $detailId);
        $stream = (new RegistrationDocuments())->stream($row?->file_name);
        if ($stream === null) {
            throw new NotFoundHttpException();
        }
        Yii::$app->response->headers->set('Cache-Control', 'private, no-store');
        return Yii::$app->response->sendStreamAsFile($stream, basename($row->file_name), [
            'mimeType' => 'application/octet-stream',
        ]);
    }
}
