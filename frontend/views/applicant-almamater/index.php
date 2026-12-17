<?php

$this->title = $title;
$labels = [
    'educational_stage_id' => Yii::t('frontend', 'Education level'),
    'title' => Yii::t('frontend', 'School name'),
    'national_school_principal_number' => Yii::t('frontend', 'National school number (NPSN)'),
    'school_status' => Yii::t('frontend', 'School status'),
    'national_registration_number' => Yii::t('frontend', 'National student number (NISN)'),
    'school_registration_number' => Yii::t('frontend', 'School student number'),
    'tuition_payer' => Yii::t('frontend', 'Tuition payer'),
    'study_time_length' => Yii::t('frontend', 'Length of study'),
    'date_graduation' => Yii::t('frontend', 'Graduation date'),
    'certificate_serial_number' => Yii::t('frontend', 'Certificate serial number'),
    'examination_serial_number' => Yii::t('frontend', 'Examination result serial number'),
    'examination_card_number' => Yii::t('frontend', 'Examination candidate number'),
    'address_street' => Yii::t('frontend', 'Address'),
    'address_village' => Yii::t('frontend', 'Village / urban village'),
    'address_sub_district' => Yii::t('frontend', 'Subdistrict'),
    'address_city' => Yii::t('frontend', 'City / regency'),
    'address_province' => Yii::t('frontend', 'Province'),
    'residence_id' => Yii::t('frontend', 'Residence'),
    'transportation_id' => Yii::t('frontend', 'Transportation'),
    'distance' => Yii::t('frontend', 'Distance'),
    'phone_number' => Yii::t('frontend', 'Phone number'),
    'description' => Yii::t('frontend', 'Description'),
];
echo $this->render('/registration/_details', compact(
    'context', 'title', 'applicant', 'rows', 'detail', 'fields', 'summaryFields', 'options', 'editable', 'labels'
));
