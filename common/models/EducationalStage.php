<?php

namespace common\models;

use common\models\base\EducationalStage as BaseEducationalStage;
use DomainException;
use InvalidArgumentException;

class EducationalStage extends BaseEducationalStage
{
    public const LEVEL_SD = 'sd';
    public const LEVEL_SMP = 'smp';

    public const PREVIOUS_SCHOOL_LEVELS = [
        self::LEVEL_SD => 'SD Sederajat',
        self::LEVEL_SMP => 'SMP Sederajat',
    ];

    public static function findPreviousSchoolStage(string $level): ?self
    {
        $title = self::PREVIOUS_SCHOOL_LEVELS[$level]
            ?? throw new InvalidArgumentException('Unknown previous-school level.');

        $stages = static::find()->andWhere(['title' => $title])->limit(2)->all();
        if (count($stages) > 1) {
            throw new DomainException('The previous-school reference is ambiguous.');
        }

        return $stages[0] ?? null;
    }
}
