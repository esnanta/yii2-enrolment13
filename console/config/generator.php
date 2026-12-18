<?php

use common\migrations\project\ApplicantSchema;
use common\migrations\project\ReferenceSchema;
use common\models\Registration;

$detailWriter = '\\' . Registration::class . '::writeAdministrativeDetail';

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
    'crudReferences' => [
        'applicant_id' => ['mode' => 'ajax', 'display' => 'title', 'permission' => 'applicant.index'],
        'user_id' => ['mode' => 'ajax', 'display' => 'username', 'permission' => 'administrator'],
        'approved_by' => ['mode' => 'ajax', 'display' => 'username', 'permission' => 'administrator'],
        'event_id' => ['mode' => 'searchable'],
    ],
    // Reviewed controller and six views at a5ecb5cb, sorted by path.
    'reviewedDetailHashes' => [
        'ApplicantAlmamater' => '660f21cab5636508d180a8f396e5a2547085d1a8a5dbd6167ef5ba9070c05779',
        'ApplicantDocument' => 'f05cbdcd0c70cee1633b62f871889be4459689b86895d82cea3b175cf707ae10',
        'ApplicantFamily' => 'fdf02143fcafb1af5a4ce9ef821906a6244d1338dfb8ec20cec0693e31a09343',
        'ApplicantGrade' => 'e252dcbf06f637e1ba8333724cd5d33db79879ff17341abae08ef0a6243fbc4c',
    ],
    'crudMetadata' => [
        'Applicant' => [
            'preserveCrud' => true,
            'fieldInputs' => ['email' => 'email'],
            'helpers' => [
                'final_status' => "\\backend\\models\\ApplicantReport::statusOptions('final_status')",
                'approval_status' => "\\backend\\models\\ApplicantReport::statusOptions('approval_status')",
                'gender_status' => "\\backend\\models\\ApplicantReport::statusOptions('gender_status')",
            ],
        ],
        'ApplicantAlmamater' => ['administrativeDetailWriter' => $detailWriter],
        'ApplicantDocument' => ['administrativeDetailWriter' => $detailWriter],
        'ApplicantFamily' => [
            'administrativeDetailWriter' => $detailWriter,
            'helpers' => [
                'family_type' => "[1 => \\Yii::t('backend', 'Father'), 2 => \\Yii::t('backend', 'Mother'), 3 => \\Yii::t('backend', 'Guardian')]",
            ],
        ],
        'ApplicantGrade' => ['administrativeDetailWriter' => $detailWriter],
    ],
    'crudVersionField' => 'expectedVersion',
    'crudFormClass' => 'enrolment-crud-form',
    'searchTimeZone' => 'Asia/Jakarta',
];
