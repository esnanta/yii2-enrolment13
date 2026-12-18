<?php

namespace common\models;

use common\models\base\ApplicantGrade as BaseApplicantGrade;

class ApplicantGrade extends BaseApplicantGrade
{
    /** Called within the registration lock and transaction. Returns the number of inserted rows. */
    public static function initializeFor(Applicant $applicant): int
    {
        $options = (new RegistrationDetails('grade'))->options();
        $existing = [];
        foreach (self::find()->andWhere(['applicant_id' => $applicant->id])->all() as $row) {
            if (isset($existing[$row->course_id][$row->semester_id])) {
                throw new \DomainException('Duplicate registration grade records require administrative review.');
            }
            $existing[$row->course_id][$row->semester_id] = true;
        }
        $inserted = 0;
        foreach ($options['course_id'] as $courseId => $title) {
            foreach ($options['semester_id'] as $semesterId => $semester) {
                if (isset($existing[$courseId][$semesterId])) {
                    continue;
                }
                $row = new self([
                    'applicant_id' => $applicant->id, 'office_id' => $applicant->office_id,
                    'event_id' => $applicant->event_id, 'course_id' => $courseId,
                    'semester_id' => $semesterId, 'title' => $title, 'grade' => null,
                ]);
                if (!$row->save()) {
                    throw new \DomainException('The registration grades could not be initialized.');
                }
                ++$inserted;
            }
        }
        return $inserted;
    }
}
