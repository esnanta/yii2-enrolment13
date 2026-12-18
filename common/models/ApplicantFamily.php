<?php

namespace common\models;

use common\models\base\ApplicantFamily as BaseApplicantFamily;

class ApplicantFamily extends BaseApplicantFamily
{
    public const FAMILY_TYPE_FATHER = 1;
    public const FAMILY_TYPE_MOTHER = 2;
    public const FAMILY_TYPE_GUARDIAN = 3;
    public const FAMILY_TYPES = [self::FAMILY_TYPE_FATHER, self::FAMILY_TYPE_MOTHER, self::FAMILY_TYPE_GUARDIAN];

    /** Called within the registration lock and transaction. */
    public static function initializeFor(Applicant $applicant): void
    {
        foreach (self::FAMILY_TYPES as $type) {
            if (self::find()->andWhere(['applicant_id' => $applicant->id, 'family_type' => $type])->exists()) {
                continue;
            }
            $row = new self(['applicant_id' => $applicant->id, 'office_id' => $applicant->office_id,
                'event_id' => $applicant->event_id, 'family_type' => $type]);
            if (!$row->save()) {
                throw new \DomainException('The registration family could not be initialized.');
            }
        }
    }
}
