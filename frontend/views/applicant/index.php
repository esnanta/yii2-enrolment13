<?php

use common\models\Applicant;
use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = Yii::t('frontend', 'Applicant');
$this->params['breadcrumbs'] = [$this->title];
$new = $applicant->isNewRecord;
?>
<?php if (!$new): ?>
    <?= $this->render('/registration/_context', $context) ?>
<?php endif; ?>
<div class="row">
    <div class="<?= $editable || $new ? 'col-12' : 'col-lg-8' ?>">
        <?php if ($editable): ?>
            <?= $this->render('_form', compact('applicant', 'users', 'events', 'religions', 'hasPortrait')) ?>
        <?php elseif ($new): ?>
            <p class="alert alert-info"><?= Html::encode(Yii::t('frontend', 'Registration is closed.')) ?></p>
        <?php else: ?>
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title"><?= Yii::t('frontend', 'Biodata') ?></h2>
                </div>
                <div class="card-body table-responsive">
                    <?= DetailView::widget([
                        'model' => $applicant,
                        'options' => ['class' => 'table table-striped table-bordered detail-view enrolment-crud-detail'],
                        'attributes' => [
                            ['attribute' => 'record_number', 'label' => Yii::t('frontend', 'Registration number')],
                            ['attribute' => 'title', 'label' => Yii::t('frontend', 'Full name')],
                            ['attribute' => 'nick_name', 'label' => Yii::t('frontend', 'Nickname')],
                            ['attribute' => 'family_card_number', 'label' => Yii::t('frontend', 'Family card number (KK)')],
                            ['attribute' => 'identity_number', 'label' => Yii::t('frontend', 'Identity number (NIK)')],
                            ['attribute' => 'birth_certificate_number', 'label' => Yii::t('frontend', 'Birth certificate number')],
                            ['attribute' => 'birth_place', 'label' => Yii::t('frontend', 'Place of birth')],
                            ['attribute' => 'date_birth', 'label' => Yii::t('frontend', 'Date of birth'), 'value' => $applicant->date_birth ? substr($applicant->date_birth, 0, 10) : null],
                            ['attribute' => 'gender_status', 'label' => Yii::t('frontend', 'Gender'), 'value' => ([Applicant::GENDER_STATUS_MALE => Yii::t('frontend', 'Male'), Applicant::GENDER_STATUS_FEMALE => Yii::t('frontend', 'Female')])[$applicant->gender_status] ?? null],
                            ['attribute' => 'religion_id', 'label' => Yii::t('frontend', 'Religion'), 'value' => ($religions)[$applicant->religion_id] ?? null],
                            ['attribute' => 'citizenship_status', 'label' => Yii::t('frontend', 'Citizenship'), 'value' => ([Applicant::CITIZENSHIP_STATUS_WNI => Yii::t('frontend', 'Indonesian'), Applicant::CITIZENSHIP_STATUS_WNA => Yii::t('frontend', 'Foreign')])[$applicant->citizenship_status] ?? null],
                            ['attribute' => 'email', 'label' => Yii::t('frontend', 'Email')],
                            ['attribute' => 'phone_number', 'label' => Yii::t('frontend', 'Phone number')],
                            ['attribute' => 'address_street', 'label' => Yii::t('frontend', 'Address')],
                            ['attribute' => 'address_village', 'label' => Yii::t('frontend', 'Village / urban village')],
                            ['attribute' => 'address_sub_district', 'label' => Yii::t('frontend', 'Subdistrict')],
                            ['attribute' => 'address_city', 'label' => Yii::t('frontend', 'City / regency')],
                            ['attribute' => 'address_province', 'label' => Yii::t('frontend', 'Province')],
                            ['attribute' => 'blood_type', 'label' => Yii::t('frontend', 'Blood type'), 'value' => ([Applicant::BLOOD_TYPE_A => 'A', Applicant::BLOOD_TYPE_B => 'B', Applicant::BLOOD_TYPE_AB => 'AB', Applicant::BLOOD_TYPE_O => 'O'])[$applicant->blood_type] ?? null],
                            ['attribute' => 'height', 'label' => Yii::t('frontend', 'Height (cm)')],
                            ['attribute' => 'weight', 'label' => Yii::t('frontend', 'Weight (kg)')],
                            ['attribute' => 'head_circle', 'label' => Yii::t('frontend', 'Head circumference (cm)')],
                            ['attribute' => 'illness', 'label' => Yii::t('frontend', 'Medical history')],
                            ['attribute' => 'disability', 'label' => Yii::t('frontend', 'Disability')],
                            ['attribute' => 'birth_order', 'label' => Yii::t('frontend', 'Birth order')],
                            ['attribute' => 'number_of_sibling', 'label' => Yii::t('frontend', 'Number of siblings')],
                            ['attribute' => 'number_of_step_sibling', 'label' => Yii::t('frontend', 'Number of step siblings')],
                            ['attribute' => 'number_of_dependent', 'label' => Yii::t('frontend', 'Number of dependents')],
                            ['attribute' => 'child_status', 'label' => Yii::t('frontend', 'Child status'), 'value' => ([Applicant::CHILD_STATUS_BIOLOGICAL => Yii::t('frontend', 'Biological child'), Applicant::CHILD_STATUS_STEP => Yii::t('frontend', 'Stepchild'), Applicant::CHILD_STATUS_ADOPTED => Yii::t('frontend', 'Adopted child')])[$applicant->child_status] ?? null],
                            ['attribute' => 'native_language', 'label' => Yii::t('frontend', 'Native language')],
                            ['attribute' => 'hobby', 'label' => Yii::t('frontend', 'Hobby')],
                            ['attribute' => 'description', 'label' => Yii::t('frontend', 'Description')],
                        ],
                    ]) ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
    <?php if (!$new && !$editable): ?>
        <div class="col-lg-4">
            <?= $this->render('_portrait', compact('applicant', 'hasPortrait', 'editable')) ?>
        </div>
    <?php endif; ?>
</div>
<?= Html::a(Yii::t('frontend', 'Summary'), ['/registration/index', 'id' => $applicant->id],
    ['class' => 'btn btn-secondary mb-3']) ?>
