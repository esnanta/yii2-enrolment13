<?php

namespace console\components;

use common\models\ApplicantDocument;
use common\models\RegistrationDocuments;
use InvalidArgumentException;
use League\Flysystem\FilesystemException;
use RuntimeException;
use Yii;
use yii\db\StaleObjectException;

final class LegacyDocumentImporter
{
    public function run(string $source, bool $apply): array
    {
        $root = realpath($source);
        if ($root === false || !is_dir($root) || !is_readable($root)) {
            throw new InvalidArgumentException('Provide the readable directory containing the legacy documents.');
        }
        foreach (['@frontend/web', '@backend/web', '@storage/web', '@api/web'] as $webRoot) {
            $public = realpath(Yii::getAlias($webRoot));
            if ($public !== false && ($root === $public || str_starts_with($root, $public . DIRECTORY_SEPARATOR))) {
                throw new InvalidArgumentException('Use an offline copy of the legacy directory outside the public web roots.');
            }
        }

        $summary = array_fill_keys(['managed', 'ready', 'imported', 'missing', 'invalid', 'ambiguous', 'failed'], 0);
        $query = ApplicantDocument::find()->withDeleted()->andWhere(['not', ['file_name' => null]])
            ->andWhere(['<>', 'file_name', '']);
        $owners = [];
        foreach ((clone $query)->select(['file_name', 'applicant_id'])->asArray()->each() as $reference) {
            $owners[$reference['file_name']][(int) $reference['applicant_id']] = true;
        }

        $storage = new RegistrationDocuments();
        foreach ($query->each() as $document) {
            $name = $document->file_name;
            if (RegistrationDocuments::isManaged($name)) {
                ++$summary['managed'];
                continue;
            }
            if (!$document->applicant_id || strpbrk($name, '/\\') !== false || preg_match('/[[:cntrl:]]/', $name)) {
                ++$summary['invalid'];
                continue;
            }
            if (count($owners[$name]) > 1) {
                ++$summary['ambiguous'];
                continue;
            }
            $path = $root . DIRECTORY_SEPARATOR . $name;
            if (!is_link($path) && !file_exists($path)) {
                ++$summary['missing'];
                continue;
            }
            if (is_link($path) || !is_file($path) || !is_readable($path)
                || RegistrationDocuments::legacyExtension($path) === null) {
                ++$summary['invalid'];
                continue;
            }
            if (!$apply) {
                ++$summary['ready'];
                continue;
            }

            $privatePath = null;
            try {
                $privatePath = $storage->storeLegacy($path);
                $document->file_name = $privatePath;
                if ($document->update(false, ['file_name']) !== 1) {
                    throw new RuntimeException('The document reference could not be updated.');
                }
                ++$summary['imported'];
            } catch (StaleObjectException | FilesystemException | RuntimeException $exception) {
                $storage->removeUnused($privatePath);
                ++$summary['failed'];
            }
        }
        return $summary;
    }
}
