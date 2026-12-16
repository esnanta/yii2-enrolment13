<?php

use common\models\Applicant;
use common\models\RegistrationDetails;
use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = $applicant->event?->title ?: Yii::t('frontend', 'Application');
?>
<p><?= Html::a(Yii::t('frontend', 'Registration'), ['index']) ?></p>
<h1><?= Html::encode($this->title) ?></h1>
<nav class="nav nav-pills mb-3" aria-label="<?= Html::encode(Yii::t('frontend', 'Registration details')) ?>">
    <?php foreach (RegistrationDetails::sections() as $section => $label): ?>
        <?= Html::a(Html::encode($label), ['detail', 'id' => $applicant->id, 'section' => $section], ['class' => 'nav-link']) ?>
    <?php endforeach; ?>
</nav>
<?php if ($editable): ?>
    <?php $form = ActiveForm::begin(['id' => 'registration-draft', 'action' => ['update', 'id' => $applicant->id]]); ?>
    <?= Html::hiddenInput('expectedVersion', (string) $applicant->verlock) ?>
    <?= $form->errorSummary($applicant) ?>
    <?= $form->field($applicant, 'title')->textInput(['maxlength' => true])->label(Yii::t('frontend', 'Full name')) ?>
    <?= $form->field($applicant, 'date_birth')->input('date', ['value' => substr((string) $applicant->date_birth, 0, 10)])->label(Yii::t('frontend', 'Date of birth')) ?>
    <?= $form->field($applicant, 'birth_place')->textInput()->label(Yii::t('frontend', 'Place of birth')) ?>
    <?= $form->field($applicant, 'gender_status')->dropDownList([
        Applicant::GENDER_STATUS_MALE => Yii::t('frontend', 'Male'),
        Applicant::GENDER_STATUS_FEMALE => Yii::t('frontend', 'Female'),
    ], ['prompt' => Yii::t('frontend', 'Select if available')])->label(Yii::t('frontend', 'Gender')) ?>
    <?= $form->field($applicant, 'phone_number')->input('tel')->label(Yii::t('frontend', 'Phone number')) ?>
    <?= $form->field($applicant, 'address_street')->textInput()->label(Yii::t('frontend', 'Address')) ?>
    <?= $form->field($applicant, 'address_city')->textInput()->label(Yii::t('frontend', 'City / regency')) ?>
    <?= Html::submitButton(Yii::t('frontend', 'Save draft'), ['class' => 'btn btn-primary']) ?>
    <?php ActiveForm::end(); ?>

    <?= Html::beginForm(['finalize', 'id' => $applicant->id], 'post', ['id' => 'registration-finalize', 'class' => 'mt-4']) ?>
    <?= Html::hiddenInput('expectedVersion', (string) $applicant->verlock) ?>
    <p><?= Html::encode(Yii::t('frontend', 'Save the draft before finalizing. Full name, date of birth, and phone number are required.')) ?></p>
    <?= Html::submitButton(Yii::t('frontend', 'Finalize'), [
        'class' => 'btn btn-success',
        'data-confirm' => Yii::t('frontend', 'Finalize this registration? The data will become read-only.'),
    ]) ?>
    <?= Html::endForm() ?>
<?php else: ?>
    <?php if ($applicant->isFinalized()): ?>
        <p class="alert alert-success"><?= Html::encode(Yii::t('frontend', 'Registration has been finalized.')) ?></p>
    <?php else: ?>
        <p><?= Html::encode(Yii::t('frontend', 'Registration for this event is closed.')) ?></p>
    <?php endif; ?>
    <?= DetailView::widget([
        'model' => $applicant,
        'attributes' => [
            ['attribute' => 'record_number', 'label' => Yii::t('frontend', 'Registration number')],
            ['attribute' => 'title', 'label' => Yii::t('frontend', 'Full name')],
            ['label' => Yii::t('frontend', 'Date of birth'), 'value' => $applicant->date_birth ? substr($applicant->date_birth, 0, 10) : null],
            ['attribute' => 'phone_number', 'label' => Yii::t('frontend', 'Phone number')],
            ['attribute' => 'address_street', 'label' => Yii::t('frontend', 'Address')],
            ['attribute' => 'address_city', 'label' => Yii::t('frontend', 'City / regency')],
        ],
    ]) ?>
<?php endif; ?>
