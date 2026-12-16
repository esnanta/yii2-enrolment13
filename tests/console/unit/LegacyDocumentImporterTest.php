<?php

namespace tests\console\unit;

use Codeception\Test\Unit;
use common\models\Applicant;
use common\models\ApplicantDocument;
use common\models\RegistrationDocuments;
use console\components\LegacyDocumentImporter;
use Yii;
use yii\helpers\FileHelper;

final class LegacyDocumentImporterTest extends Unit
{
    public function testItCopiesOnlyUnambiguousDocumentsAndCanBeRepeated(): void
    {
        $db = ApplicantDocument::getDb();
        self::assertSame(env('TEST_DB_DSN'), $db->dsn);
        self::assertNotSame(env('DB_DSN'), $db->dsn);
        $directory = sys_get_temp_dir() . '/legacy-document-test-' . bin2hex(random_bytes(8));
        $source = $directory . '/source';
        FileHelper::createDirectory($source, 0700);
        $private = $directory . '/private';
        $original = Yii::$app->params['registrationDocumentPath'] ?? null;
        Yii::$app->params['registrationDocumentPath'] = $private;
        $transaction = $db->beginTransaction();
        try {
            $applicant = new Applicant(['title' => 'Legacy document test applicant']);
            $other = new Applicant(['title' => 'Other legacy document test applicant']);
            self::assertTrue($applicant->save());
            self::assertTrue($other->save());
            $token = bin2hex(random_bytes(8));
            $valid = $this->document($applicant, $token . '-valid.pdf');
            $shared = $this->document($applicant, $token . '-shared.pdf');
            $this->document($other, $shared->file_name);
            $fake = $this->document($applicant, $token . '-fake.pdf');
            $missing = $this->document($applicant, $token . '-missing.pdf');
            $traversal = $this->document($applicant, '../' . $token . '-valid.pdf');
            $linked = $this->document($applicant, $token . '-linked.pdf');
            $contents = "%PDF-1.4\n%%EOF\n";
            file_put_contents($source . '/' . $valid->file_name, $contents);
            file_put_contents($source . '/' . $shared->file_name, $contents);
            file_put_contents($source . '/' . $fake->file_name, 'Invalid file contents');
            symlink($source . '/' . $valid->file_name, $source . '/' . $linked->file_name);

            $importer = new LegacyDocumentImporter();
            $audit = $importer->run($source, false);
            self::assertSame(1, $audit['ready']);
            self::assertGreaterThanOrEqual(2, $audit['ambiguous']);
            self::assertGreaterThanOrEqual(3, $audit['invalid']);
            self::assertGreaterThanOrEqual(1, $audit['missing']);
            self::assertDirectoryDoesNotExist($private);
            self::assertSame($token . '-valid.pdf', ApplicantDocument::findOne($valid->id)->file_name);

            $import = $importer->run($source, true);
            self::assertSame(1, $import['imported']);
            self::assertSame(0, $import['failed']);
            $stored = ApplicantDocument::findOne($valid->id);
            self::assertTrue(RegistrationDocuments::isManaged($stored->file_name));
            self::assertSame(1, (int) $stored->verlock);
            self::assertSame($valid->document_status, $stored->document_status);
            foreach ([$shared, $fake, $missing, $traversal, $linked] as $skipped) {
                self::assertSame($skipped->file_name, ApplicantDocument::findOne($skipped->id)->file_name);
            }
            $stream = (new RegistrationDocuments())->stream($stored->file_name);
            self::assertIsResource($stream);
            self::assertSame($contents, stream_get_contents($stream));
            fclose($stream);
            self::assertSame($contents, file_get_contents($source . '/' . $valid->file_name));
            self::assertSame(0, $importer->run($source, true)['imported']);
            self::assertSame($stored->file_name, ApplicantDocument::findOne($valid->id)->file_name);
        } finally {
            $transaction->rollBack();
            if ($original === null) {
                unset(Yii::$app->params['registrationDocumentPath']);
            } else {
                Yii::$app->params['registrationDocumentPath'] = $original;
            }
            FileHelper::removeDirectory($directory);
        }
    }

    private function document(Applicant $applicant, string $name): ApplicantDocument
    {
        $document = new ApplicantDocument(['applicant_id' => $applicant->id, 'file_name' => $name]);
        self::assertTrue($document->save());
        return $document;
    }
}
