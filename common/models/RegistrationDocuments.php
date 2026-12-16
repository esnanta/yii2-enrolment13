<?php

namespace common\models;

use common\components\filesystem\LocalFlysystemBuilder;
use common\validators\UploadRules;
use DomainException;
use Intervention\Image\Exceptions\RuntimeException as ImageRuntimeException;
use Intervention\Image\ImageManager;
use League\Flysystem\FilesystemException;
use RuntimeException;
use trntv\filekit\Storage;
use Yii;
use yii\base\DynamicModel;
use yii\helpers\FileHelper;
use yii\web\UploadedFile;

final class RegistrationDocuments
{
    private const STORAGE_PATH = '@storage/applicant/documents';
    private const FORMER_STORAGE_PATH = '@backend/runtime/registration-documents';

    private const MIME_BY_EXTENSION = [
        'pdf' => 'application/pdf',
        'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'png' => 'image/png',
    ];

    private ?Storage $storage = null;

    public function store(UploadedFile $file): string
    {
        $validated = DynamicModel::validateData(['file' => $file], [
            ['file', 'file', 'extensions' => array_keys(self::MIME_BY_EXTENSION),
                'mimeTypes' => array_unique(array_values(self::MIME_BY_EXTENSION)), 'maxSize' => 5_000_000],
        ]);
        if ($validated->hasErrors() || UploadRules::isExecutableName($file->name)) {
            throw new DomainException(Yii::t('frontend', 'Upload a PDF, JPG, or PNG of at most 5 MB.'));
        }

        $path = $this->storage()->save($file, false, false, ['visibility' => 'private'], 'registration');
        if ($path === false) {
            throw new DomainException(Yii::t('frontend', 'The document could not be saved.'));
        }
        return $path;
    }

    public static function legacyExtension(string $source): ?string
    {
        $extension = strtolower(pathinfo($source, PATHINFO_EXTENSION));
        return !UploadRules::isExecutableName(basename($source))
            && isset(self::MIME_BY_EXTENSION[$extension])
            && FileHelper::getMimeType($source, null, false) === self::MIME_BY_EXTENSION[$extension]
            ? $extension : null;
    }

    public function storeLegacy(string $source): string
    {
        $extension = self::legacyExtension($source);
        if ($extension === null || ($stream = @fopen($source, 'rb')) === false) {
            throw new RuntimeException('The legacy document is unreadable or its file type is invalid.');
        }
        try {
            $path = 'registration/' . Yii::$app->security->generateRandomString() . '.' . $extension;
            $this->storage()->getFilesystem()->writeStream($path, $stream, ['visibility' => 'private']);
            return $path;
        } finally {
            if (is_resource($stream)) {
                fclose($stream);
            }
        }
    }

    public static function isManaged(?string $path): bool
    {
        return $path !== null && preg_match('~^registration/[A-Za-z0-9_-]+\.(?:pdf|jpe?g|png)$~iD', $path) === 1;
    }

    public function storePortrait(UploadedFile $file): string
    {
        $rules = UploadRules::images();
        $rules[0] += ['maxSize' => 5_000_000, 'maxWidth' => 4096, 'maxHeight' => 4096];
        if (DynamicModel::validateData(['file' => $file], $rules)->hasErrors() || UploadRules::isExecutableName($file->name)) {
            throw new DomainException(Yii::t('frontend', 'Use a JPG, PNG, GIF, or WebP photo up to 5 MB and 4096 pixels per side.'));
        }

        try {
            $image = ImageManager::gd(decodeAnimation: false)->read($file->tempName)->cover(215, 215)->toJpeg();
            $path = 'registration/portrait-' . Yii::$app->security->generateRandomString() . '.jpg';
            $this->storage()->getFilesystem()->write($path, (string) $image, ['visibility' => 'private']);
            return $path;
        } catch (ImageRuntimeException | FilesystemException $exception) {
            throw new DomainException(Yii::t('frontend', 'The photo could not be saved.'), 0, $exception);
        }
    }

    public static function isPortrait(?string $path): bool
    {
        return $path !== null && preg_match('~^registration/portrait-[A-Za-z0-9_-]+\.jpg$~D', $path) === 1;
    }

    public function hasPortrait(?string $path): bool
    {
        return self::isPortrait($path) && $this->findStorage($path) !== null;
    }

    public function removeUnused(?string $path): void
    {
        if (!self::isManaged($path) || ApplicantDocument::find()->withDeleted()->where(['file_name' => $path])->exists()
            || (self::isPortrait($path) && Applicant::find()->withDeleted()->where(['file_name' => $path])->exists())) {
            return;
        }
        try {
            foreach ($this->existingStorages() as $storage) {
                $storage->delete($path);
            }
        } catch (FilesystemException $exception) {
            Yii::warning($exception, __METHOD__);
        }
    }

    /** @return resource|null */
    public function stream(?string $path)
    {
        if (!self::isManaged($path)) {
            return null;
        }
        return $this->findStorage($path)?->getFilesystem()->readStream($path);
    }

    private function findStorage(string $path): ?Storage
    {
        foreach ($this->existingStorages() as $storage) {
            if ($storage->getFilesystem()->fileExists($path)) {
                return $storage;
            }
        }
        return null;
    }

    private function storage(): Storage
    {
        return $this->storage ??= $this->buildStorage($this->storagePath());
    }

    private function storagePath(): string
    {
        return Yii::$app->params['registrationDocumentPath'] ?? self::STORAGE_PATH;
    }

    /** @return iterable<Storage> */
    private function existingStorages(): iterable
    {
        if (is_dir(Yii::getAlias($this->storagePath()))) {
            yield $this->storage();
        }

        if (!isset(Yii::$app->params['registrationDocumentPath']) && is_dir(Yii::getAlias(self::FORMER_STORAGE_PATH))) {
            yield $this->buildStorage(self::FORMER_STORAGE_PATH);
        }
    }

    private function buildStorage(string $path): Storage
    {
        return new Storage([
            'useDirindex' => false,
            'filesystem' => [
                'class' => LocalFlysystemBuilder::class,
                'path' => $path,
            ],
        ]);
    }
}
