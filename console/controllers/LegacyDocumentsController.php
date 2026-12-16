<?php

namespace console\controllers;

use common\models\ApplicantDocument;
use console\components\LegacyDocumentImporter;
use InvalidArgumentException;
use yii\console\Controller;
use yii\console\ExitCode;

final class LegacyDocumentsController extends Controller
{
    public bool $apply = false;

    public function options($actionID): array
    {
        return array_merge(parent::options($actionID), ['apply']);
    }

    /**
     * Audit an offline copy of backend/web/uploads/document, or import verified matches with --apply.
     * @param string|null $source Archive directory. Defaults to LEGACY_REGISTRATION_DOCUMENT_PATH.
     */
    public function actionImport(?string $source = null): int
    {
        $source ??= env('LEGACY_REGISTRATION_DOCUMENT_PATH');
        if ($source === null || trim($source) === '') {
            $this->stderr("Set LEGACY_REGISTRATION_DOCUMENT_PATH or pass the archive directory.\n");
            return ExitCode::USAGE;
        }

        $database = ApplicantDocument::getDb()->createCommand('SELECT DATABASE()')->queryScalar();
        $this->stdout("Database: {$database}\nMode: " . ($this->apply ? 'import' : 'audit') . "\n");
        try {
            $summary = (new LegacyDocumentImporter())->run($source, $this->apply);
        } catch (InvalidArgumentException $exception) {
            $this->stderr($exception->getMessage() . "\n");
            return ExitCode::DATAERR;
        }

        foreach ($summary as $category => $count) {
            $this->stdout("$category: $count\n");
        }
        return $summary['failed'] > 0 ? ExitCode::UNSPECIFIED_ERROR : ExitCode::OK;
    }
}
