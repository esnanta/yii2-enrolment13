<?php

namespace tests\common\unit;

use Codeception\Test\Unit;
use common\models\RegistrationDocuments;
use Yii;
use yii\helpers\FileHelper;

final class RegistrationDocumentsStorageTest extends Unit
{
    public function testDocumentsUsePrivateStorageAndCanStillReadTheFormerDirectory(): void
    {
        $root = sys_get_temp_dir() . '/registration-storage-test-' . bin2hex(random_bytes(8));
        $oldStorage = Yii::getAlias('@storage');
        $oldBackend = Yii::getAlias('@backend');
        Yii::setAlias('@storage', $root . '/storage');
        Yii::setAlias('@backend', $root . '/backend');

        try {
            $contents = "%PDF-1.4\n%%EOF\n";
            $former = $root . '/backend/runtime/registration-documents';
            FileHelper::createDirectory($former . '/registration');
            file_put_contents($former . '/registration/previous.pdf', $contents);
            $documents = new RegistrationDocuments();
            $this->assertStreamContents($documents, 'registration/previous.pdf', $contents);

            $source = $root . '/source.pdf';
            file_put_contents($source, $contents);
            $managed = $documents->storeLegacy($source);
            self::assertFileExists($root . '/storage/applicant/documents/' . $managed);
            self::assertFileDoesNotExist($root . '/storage/web/source/' . $managed);
            self::assertFileDoesNotExist($former . '/' . $managed);
            $this->assertStreamContents($documents, $managed, $contents);
            self::assertNull($documents->stream('../source.pdf'));
        } finally {
            Yii::setAlias('@storage', $oldStorage);
            Yii::setAlias('@backend', $oldBackend);
            FileHelper::removeDirectory($root);
        }
    }

    private function assertStreamContents(RegistrationDocuments $documents, string $path, string $contents): void
    {
        $stream = $documents->stream($path);
        self::assertIsResource($stream);
        try {
            self::assertSame($contents, stream_get_contents($stream));
        } finally {
            fclose($stream);
        }
    }
}
