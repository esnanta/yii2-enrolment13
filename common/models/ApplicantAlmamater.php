<?php

namespace common\models;

use common\models\base\ApplicantAlmamater as BaseApplicantAlmamater;

class ApplicantAlmamater extends BaseApplicantAlmamater
{
    /** Called within the registration lock and transaction. */
    public static function initializeFor(Applicant $applicant): void
    {
        foreach (EducationalStage::PREVIOUS_SCHOOL_LEVELS as $level => $title) {
            $stage = EducationalStage::findPreviousSchoolStage($level)
                ?? throw new \DomainException('The required previous-school reference is unavailable.');
            $row = self::forStage($applicant, (int) $stage->id);
            if ($row->isNewRecord && !$row->save()) {
                throw new \DomainException('The registration school records could not be initialized.');
            }
        }
    }

    public static function forStage(Applicant $applicant, int $stageId): self
    {
        $rows = self::find()->andWhere(['applicant_id' => $applicant->id,
            'educational_stage_id' => $stageId])->limit(2)->all();
        if (count($rows) > 1) {
            throw new \DomainException('Duplicate previous-school records require administrative review.');
        }
        return $rows[0] ?? new self(['applicant_id' => $applicant->id,
            'office_id' => $applicant->office_id, 'event_id' => $applicant->event_id,
            'educational_stage_id' => $stageId]);
    }
}
