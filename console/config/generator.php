<?php

use common\migrations\project\ApplicantSchema;
use common\migrations\project\ReferenceSchema;

return [
    'modelGroups' => [
        'reference' => array_keys(ReferenceSchema::BUSINESS),
        'applicant' => array_keys(ApplicantSchema::BUSINESS),
    ],
    'internalColumns' => array_keys(ReferenceSchema::AUDIT),
    'additionalRelationModels' => ['User'],
    'stringPrimaryKeys' => ['counter' => 8],
    'crudGroup' => 'reference',
    'crudTransactionGroup' => 'applicant',
    'crudTables' => [
        'religion', 'residence', 'transportation', 'occupation', 'income', 'educational_stage',
        'course', 'semester', 'document',
    ],
    'crudFields' => ['title', 'sequence', 'quantity', 'description'],
    'crudGridColumns' => ['title', 'sequence', 'quantity'],
    'transactionGridColumns' => [
        'ApplicantAlmamater' => ['applicant_id', 'title', 'educational_stage_id', 'date_graduation'],
        'ApplicantDocument' => ['applicant_id', 'document_id', 'title', 'quantity', 'document_status'],
        'ApplicantFamily' => ['applicant_id', 'title', 'family_type', 'date_birth'],
        'ApplicantGrade' => ['applicant_id', 'course_id', 'semester_id', 'grade'],
    ],
    'crudVersionField' => 'expectedVersion',
    'crudFormClass' => 'enrolment-crud-form',
    'searchTimeZone' => 'Asia/Jakarta',
];
