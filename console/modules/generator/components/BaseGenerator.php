<?php

namespace console\modules\generator\components;

use RuntimeException;
use Yii;

/** Render the shared foundation from project-owned templates. */
final class BaseGenerator
{
    private const FILES = [
        'behaviors/AuditBehavior.php',
        'behaviors/UuidBehavior.php',
        'base/BaseQuery.php',
        'base/BaseActiveRecord.php',
        'base/BaseController.php',
    ];

    public function preview(): array
    {
        $files = [];
        $root = Yii::getAlias('@common');
        foreach (self::FILES as $relative) {
            $content = file_get_contents(dirname(__DIR__) . '/_gii/base/templates/' . $relative);
            if ($content === false) {
                throw new RuntimeException("Cannot read foundation template $relative.");
            }
            $files["$root/$relative"] = $content;
        }
        return $files;
    }
}
