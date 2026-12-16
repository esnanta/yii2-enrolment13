<?php

use common\models\RegistrationDetails;
use common\models\RegistrationDocuments;
use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = $title;
$labels = [
    'educational_stage_id' => Yii::t('frontend', 'Education level'),
    'title' => $section === 'school' ? Yii::t('frontend', 'School name') : Yii::t('frontend', 'Full name'),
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
    'family_type' => Yii::t('frontend', 'Family relationship'),
    'identity_number' => Yii::t('frontend', 'Identity number'),
    'birth_place' => Yii::t('frontend', 'Place of birth'),
    'date_birth' => Yii::t('frontend', 'Date of birth'),
    'religion_id' => Yii::t('frontend', 'Religion'),
    'citizenship_status' => Yii::t('frontend', 'Citizenship'),
    'occupation_id' => Yii::t('frontend', 'Occupation'),
    'income_id' => Yii::t('frontend', 'Income'),
    'semester_id' => Yii::t('frontend', 'Semester'),
    'course_id' => Yii::t('frontend', 'Course'),
    'grade' => Yii::t('frontend', 'Grade'),
    'document_id' => Yii::t('frontend', 'Document type'),
];
?>
<p><?= Html::a(Yii::t('frontend', 'Back to registration'), ['view', 'id' => $applicant->id]) ?></p>
<h1><?= Html::encode($title) ?></h1>
<?php if ($rows !== []): ?>
<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
            <tr>
                <?php foreach ($summaryFields as $field): ?>
                    <th scope="col"><?= Html::encode($labels[$field] ?? $detail->getAttributeLabel($field)) ?></th>
                <?php endforeach; ?>
                <th scope="col"><?= Html::encode(Yii::t('frontend', 'Actions')) ?></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <?php foreach ($summaryFields as $field): ?>
                        <td><?= Html::encode($options[$field][$row->$field] ?? $row->$field) ?></td>
                    <?php endforeach; ?>
                    <td>
                        <?= Html::a($editable ? Yii::t('frontend', 'Edit') : Yii::t('frontend', 'View'), ['detail', 'id' => $applicant->id, 'section' => $section, 'detailId' => $row->id]) ?>
                        <?php if ($section === 'document' && RegistrationDocuments::isManaged($row->file_name)): ?>
                            <?= Html::a(Yii::t('frontend', 'Download'), ['download', 'id' => $applicant->id, 'detailId' => $row->id], ['class' => 'ml-2']) ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php else: ?>
    <p><?= Html::encode(Yii::t('frontend', 'No data yet.')) ?></p>
<?php endif; ?>

<?php if ($editable): ?>
<div class="card">
    <div class="card-body">
        <h2 class="h5"><?= Html::encode($detail->isNewRecord ? Yii::t('frontend', 'Add data') : Yii::t('frontend', 'Edit data')) ?></h2>
        <?php $form = ActiveForm::begin(['id' => 'registration-detail', 'options' => ['enctype' => 'multipart/form-data']]); ?>
        <?= Html::hiddenInput('expectedVersion', (string) $applicant->verlock) ?>
        <?php if (!$detail->isNewRecord): ?>
            <?= Html::hiddenInput('detailVersion', (string) $detail->verlock) ?>
        <?php endif; ?>
        <?= $form->errorSummary($detail) ?>
        <?php foreach ($fields as $field): ?>
            <?php $input = $form->field($detail, $field)->label($labels[$field] ?? $detail->getAttributeLabel($field)); ?>
            <?php if (isset($options[$field])): ?>
                <?= $input->dropDownList($options[$field], ['prompt' => Yii::t('frontend', 'Select')]) ?>
            <?php elseif (in_array($field, RegistrationDetails::DATE_FIELDS, true)): ?>
                <?= $input->input('date', ['value' => is_string($detail->$field) ? substr($detail->$field, 0, 10) : null]) ?>
            <?php elseif ($field === 'description'): ?>
                <?= $input->textarea(['rows' => 3]) ?>
            <?php else: ?>
                <?= $input->textInput($field === 'grade' ? ['inputmode' => 'decimal'] : []) ?>
            <?php endif; ?>
        <?php endforeach; ?>
        <?php if ($section === 'document'): ?>
            <div class="form-group">
                <?= Html::label(Yii::t('frontend', 'PDF, JPG, or PNG document (maximum 5 MB)'), 'attachment') ?>
                <?= Html::fileInput('attachment', null, ['id' => 'attachment', 'class' => 'form-control-file',
                    'accept' => '.pdf,.jpg,.jpeg,.png']) ?>
            </div>
        <?php endif; ?>
        <?= Html::submitButton(Yii::t('frontend', 'Save'), ['class' => 'btn btn-primary']) ?>
        <?php if (!$detail->isNewRecord): ?>
            <?= Html::a(Yii::t('frontend', 'Add another entry'), ['detail', 'id' => $applicant->id, 'section' => $section], ['class' => 'btn btn-link']) ?>
        <?php endif; ?>
        <?php ActiveForm::end(); ?>
    </div>
</div>
<?php elseif (!$detail->isNewRecord): ?>
    <?= DetailView::widget([
        'model' => $detail,
        'attributes' => array_map(static fn (string $field): array => [
            'attribute' => $field,
            'label' => $labels[$field] ?? $detail->getAttributeLabel($field),
            'value' => $options[$field][$detail->$field] ?? $detail->$field,
            'format' => in_array($field, RegistrationDetails::DATE_FIELDS, true) ? 'date' : 'text',
        ], $fields),
    ]) ?>
<?php endif; ?>
