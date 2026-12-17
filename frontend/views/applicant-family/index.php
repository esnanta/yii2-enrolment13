<?php

$this->title = $title;
$labels = [
    'educational_stage_id' => Yii::t('frontend', 'Education level'),
    'title' => Yii::t('frontend', 'Full name'),
    'address_street' => Yii::t('frontend', 'Address'),
    'address_village' => Yii::t('frontend', 'Village / urban village'),
    'address_sub_district' => Yii::t('frontend', 'Subdistrict'),
    'address_city' => Yii::t('frontend', 'City / regency'),
    'address_province' => Yii::t('frontend', 'Province'),
    'phone_number' => Yii::t('frontend', 'Phone number'),
    'description' => Yii::t('frontend', 'Description'),
    'family_type' => Yii::t('frontend', 'Family relationship'),
    'identity_number' => Yii::t('frontend', 'Identity number'),
    'birth_place' => Yii::t('frontend', 'Place of birth'),
    'date_birth' => Yii::t('frontend', 'Date of birth'),
    'religion_id' => Yii::t('frontend', 'Religion'),
    'citizenship_status' => Yii::t('frontend', 'Citizenship'),
    'occupation_id' => Yii::t('frontend', 'Occupation'),
    'income_id' => Yii::t('frontend', 'Income'),
];
echo $this->render('/registration/_details', compact(
    'context', 'title', 'applicant', 'rows', 'detail', 'fields', 'summaryFields', 'options', 'editable', 'labels'
));
