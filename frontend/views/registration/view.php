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
<section class="card" id="registration-completeness">
    <div class="card-body">
        <h2 class="h5"><?= Html::encode(Yii::t('frontend', 'Registration completeness')) ?>: <?= $completeness['percent'] ?>%</h2>
        <div class="progress mb-3">
            <div class="progress-bar" role="progressbar" style="width: <?= $completeness['percent'] ?>%" aria-valuenow="<?= $completeness['percent'] ?>" aria-valuemin="0" aria-valuemax="100"></div>
        </div>
        <?php foreach ($completeness['sections'] as $key => $section): ?>
            <div><?= Html::encode($section['label']) ?>: <?= $section['filled'] ?>/<?= $section['required'] ?> (<?= $section['percent'] ?>%)</div>
        <?php endforeach; ?>
    </div>
</section>
<div class="row">
    <div class="col-lg-4 order-lg-2">
        <section class="card" aria-labelledby="registration-portrait-heading">
            <div class="card-header">
                <h2 class="card-title" id="registration-portrait-heading"><?= Html::encode(Yii::t('frontend', 'Applicant photo')) ?></h2>
            </div>
            <div class="card-body">
                <?php if ($hasPortrait): ?>
                    <div class="text-center mb-3">
                        <?= Html::img(['portrait', 'id' => $applicant->id], [
                            'class' => 'img-fluid rounded border', 'width' => 215, 'height' => 215,
                            'alt' => Yii::t('frontend', 'Applicant photo'),
                        ]) ?>
                    </div>
                <?php else: ?>
                    <p class="text-muted"><?= Html::encode(Yii::t('frontend', 'No photo uploaded.')) ?></p>
                <?php endif; ?>
                <?php if ($editable): ?>
                    <?= Html::beginForm(['upload-portrait', 'id' => $applicant->id], 'post', [
                        'id' => 'registration-portrait', 'enctype' => 'multipart/form-data',
                    ]) ?>
                    <?= Html::hiddenInput('expectedVersion', (string) $applicant->verlock) ?>
                    <div class="form-group">
                        <?= Html::label(Yii::t('frontend', 'Select your photo'), 'portrait') ?>
                        <?= Html::fileInput('portrait', null, [
                            'id' => 'portrait', 'class' => 'form-control-file', 'required' => true,
                            'accept' => 'image/jpeg,image/png,image/gif,image/webp',
                            'aria-describedby' => 'portrait-help',
                        ]) ?>
                        <small id="portrait-help" class="form-text text-muted">
                            <?= Html::encode(Yii::t('frontend', 'Use a JPG, PNG, GIF, or WebP photo up to 5 MB and 4096 pixels per side.')) ?>
                        </small>
                        <?= Html::error($applicant, 'file_name', ['class' => 'text-danger mb-0']) ?>
                    </div>
                    <?= Html::submitButton(Yii::t('frontend', $hasPortrait ? 'Replace photo' : 'Upload photo'), [
                        'class' => 'btn btn-outline-primary btn-block',
                    ]) ?>
                    <?= Html::endForm() ?>
                <?php endif; ?>
            </div>
        </section>
    </div>
    <div class="col-lg-8 order-lg-1">
        <section class="card" aria-labelledby="registration-biodata-heading">
            <div class="card-header">
                <h2 class="card-title" id="registration-biodata-heading"><?= Html::encode(Yii::t('frontend', 'Biodata')) ?></h2>
            </div>
            <div class="card-body">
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
                    <p><?= Html::encode(Yii::t('frontend', 'Complete all required registration data before finalizing.')) ?></p>
                    <?= Html::submitButton(Yii::t('frontend', 'Finalize'), [
                        'class' => 'btn btn-success',
                        'disabled' => !$completeness['complete'],
                        'data-confirm' => Yii::t('frontend', 'Finalize this registration? The data will become read-only.'),
                    ]) ?>
                    <?= Html::endForm() ?>
                <?php else: ?>
                    <?php if ($applicant->isFinalized()): ?>
                        <p class="alert alert-success"><?= Html::encode(Yii::t('frontend', 'Registration has been finalized.')) ?></p>
                        <div class="mb-3">
                            <?= Html::a(Yii::t('frontend', 'Print registration packet'), ['print-document', 'id' => $applicant->id], ['class' => 'btn btn-outline-primary']) ?>
                            <?= Html::a(Yii::t('frontend', 'Print participant card'), ['print-card', 'id' => $applicant->id], ['class' => 'btn btn-outline-primary']) ?>
                        </div>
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
            </div>
        </section>
    </div>
</div>
