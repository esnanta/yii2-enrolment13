<?php

use yii\widgets\DetailView;

$section = $options['educational_stage_id'][$detail->educational_stage_id] ?? Yii::t('frontend', 'Almamater');
$this->title = Yii::t('frontend', '{section} details', ['section' => $section]);
$this->params['breadcrumbs'] = [
    ['label' => $section, 'url' => ['index', 'id' => $applicant->id, 'level' => $this->params['schoolLevel']]],
    Yii::t('frontend', 'Detail'),
];
?>
<?= $this->render('/registration/_context', $context) ?>
<div class="card">
    <?= $this->render('/registration/_detailToolbar', compact('applicant', 'detail', 'editable') + ['backRoute' => ['index', 'id' => $applicant->id, 'level' => $this->params['schoolLevel']]]) ?>
    <div class="card-body table-responsive">
        <?= DetailView::widget([
            'model' => $detail,
            'options' => ['class' => 'table table-striped table-bordered detail-view enrolment-crud-detail'],
            'attributes' => [
                [
                    'attribute' => 'educational_stage_id',
                    'label' => Yii::t('frontend', 'Education level'),
                    'value' => $options['educational_stage_id'][$detail->educational_stage_id] ?? null,
                ],
                [
                    'attribute' => 'school_status',
                    'label' => Yii::t('frontend', 'School status'),
                    'value' => $options['school_status'][$detail->school_status] ?? null,
                ],
                ['attribute' => 'title', 'label' => Yii::t('frontend', 'School name')],
                [
                    'attribute' => 'national_school_principal_number',
                    'label' => Yii::t('frontend', 'National school number (NPSN)'),
                ],
                [
                    'attribute' => 'national_registration_number',
                    'label' => Yii::t('frontend', 'National student number (NISN)'),
                ],
                ['attribute' => 'school_registration_number', 'label' => Yii::t('frontend', 'School student number')],
                [
                    'attribute' => 'tuition_payer',
                    'label' => Yii::t('frontend', 'Tuition payer'),
                    'value' => $options['tuition_payer'][$detail->tuition_payer] ?? null,
                ],
                ['attribute' => 'study_time_length', 'label' => Yii::t('frontend', 'Length of study')],
//                ['attribute' => 'date_graduation', 'label' => Yii::t('frontend', 'Graduation date'), 'format' => 'date'],
//                ['attribute' => 'certificate_serial_number', 'label' => Yii::t('frontend', 'Certificate serial number')],
//                [
//                    'attribute' => 'examination_serial_number',
//                    'label' => Yii::t('frontend', 'Examination result serial number'),
//                ],
//                ['attribute' => 'examination_card_number', 'label' => Yii::t('frontend', 'Examination candidate number')],
                ['attribute' => 'address_street', 'label' => Yii::t('frontend', 'Address')],
                ['attribute' => 'address_village', 'label' => Yii::t('frontend', 'Village / urban village')],
                ['attribute' => 'address_sub_district', 'label' => Yii::t('frontend', 'Subdistrict')],
                ['attribute' => 'address_city', 'label' => Yii::t('frontend', 'City / regency')],
                ['attribute' => 'address_province', 'label' => Yii::t('frontend', 'Province')],
                [
                    'attribute' => 'residence_id',
                    'label' => Yii::t('frontend', 'Residence'),
                    'value' => $options['residence_id'][$detail->residence_id] ?? null,
                ],
                [
                    'attribute' => 'transportation_id',
                    'label' => Yii::t('frontend', 'Transportation'),
                    'value' => $options['transportation_id'][$detail->transportation_id] ?? null,
                ],
                ['attribute' => 'distance', 'label' => Yii::t('frontend', 'Distance')],
                ['attribute' => 'phone_number', 'label' => Yii::t('frontend', 'Phone number')],
                ['attribute' => 'description', 'label' => Yii::t('frontend', 'Description'), 'format' => 'ntext'],
            ],
        ]) ?>
    </div>
</div>
