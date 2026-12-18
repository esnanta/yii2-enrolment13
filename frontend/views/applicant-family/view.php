<?php

use yii\widgets\DetailView;

$section = $options['family_type'][$detail->family_type] ?? Yii::t('frontend', 'Family');
$this->title = Yii::t('frontend', '{section} details', ['section' => $section]);
$this->params['breadcrumbs'] = [
    ['label' => $section, 'url' => ['index', 'id' => $applicant->id, 'type' => $detail->family_type]],
    Yii::t('frontend', 'Detail'),
];
?>
<?= $this->render('/registration/_context', $context) ?>
<div class="card">
    <?= $this->render('/registration/_detailToolbar', compact('applicant', 'detail', 'editable') + ['backRoute' => ['index', 'id' => $applicant->id, 'type' => $detail->family_type]]) ?>
    <div class="card-body table-responsive">
        <?= DetailView::widget([
            'model' => $detail,
            'options' => ['class' => 'table table-striped table-bordered detail-view enrolment-crud-detail'],
            'attributes' => [
                [
                    'attribute' => 'family_type',
                    'label' => Yii::t('frontend', 'Family relationship'),
                    'value' => $options['family_type'][$detail->family_type] ?? null,
                ],
                ['attribute' => 'title', 'label' => Yii::t('frontend', 'Full name')],
                ['attribute' => 'identity_number', 'label' => Yii::t('frontend', 'Identity number')],
                [
                    'attribute' => 'citizenship_status',
                    'label' => Yii::t('frontend', 'Citizenship'),
                    'value' => $options['citizenship_status'][$detail->citizenship_status] ?? null,
                ],
                ['attribute' => 'birth_place', 'label' => Yii::t('frontend', 'Place of birth')],
                ['attribute' => 'date_birth', 'label' => Yii::t('frontend', 'Date of birth'), 'format' => 'date'],
                [
                    'attribute' => 'religion_id',
                    'label' => Yii::t('frontend', 'Religion'),
                    'value' => $options['religion_id'][$detail->religion_id] ?? null,
                ],
                [
                    'attribute' => 'educational_stage_id',
                    'label' => Yii::t('frontend', 'Education level'),
                    'value' => $options['educational_stage_id'][$detail->educational_stage_id] ?? null,
                ],
                [
                    'attribute' => 'occupation_id',
                    'label' => Yii::t('frontend', 'Occupation'),
                    'value' => $options['occupation_id'][$detail->occupation_id] ?? null,
                ],
                [
                    'attribute' => 'income_id',
                    'label' => Yii::t('frontend', 'Income'),
                    'value' => $options['income_id'][$detail->income_id] ?? null,
                ],
                ['attribute' => 'address_street', 'label' => Yii::t('frontend', 'Address')],
                ['attribute' => 'address_village', 'label' => Yii::t('frontend', 'Village / urban village')],
                ['attribute' => 'address_sub_district', 'label' => Yii::t('frontend', 'Subdistrict')],
                ['attribute' => 'address_city', 'label' => Yii::t('frontend', 'City / regency')],
                ['attribute' => 'address_province', 'label' => Yii::t('frontend', 'Province')],
                ['attribute' => 'phone_number', 'label' => Yii::t('frontend', 'Phone number')],
                ['attribute' => 'description', 'label' => Yii::t('frontend', 'Description'), 'format' => 'ntext'],
            ],
        ]) ?>
    </div>
</div>
