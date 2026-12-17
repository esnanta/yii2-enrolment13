<?php

use common\models\Applicant;
use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = Yii::t('frontend', 'Applicant');
$new = $applicant->isNewRecord;
?>
<h1><?= Html::encode($this->title) ?></h1>
<?php if (!$new): ?>
    <?= $this->render('/registration/_context', $context) ?>
<?php elseif (!$editable): ?>
    <p class="alert alert-info"><?= Html::encode(Yii::t('frontend', 'Registration is closed.')) ?></p>
<?php endif; ?>
<?php if (!$new || $editable): ?>
<div class="row">
    <?php if (!$new): ?>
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
    <?php endif; ?>
    <div class="col-lg-8 order-lg-1">
        <section class="card" aria-labelledby="registration-biodata-heading">
            <div class="card-header">
                <h2 class="card-title" id="registration-biodata-heading"><?= Html::encode(Yii::t('frontend', 'Biodata')) ?></h2>
            </div>
            <div class="card-body">
                <?php if ($editable): ?>
                    <?php $form = ActiveForm::begin([
                        'id' => 'registration-draft',
                        'action' => $new ? ['start'] : ['update', 'id' => $applicant->id],
                    ]); ?>
                    <?php if (!$new): ?>
                        <?= Html::hiddenInput('expectedVersion', (string) $applicant->verlock) ?>
                    <?php endif; ?>
                    <?= $form->errorSummary($applicant) ?>
                    <?= $form->field($applicant, 'user_id')->dropDownList($users, ['disabled' => true])->label(Yii::t('frontend', 'User')) ?>
                    <?= $form->field($applicant, 'event_id')->dropDownList($events)->label(Yii::t('frontend', 'Event')) ?>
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
                <?php else: ?>
                    <?= DetailView::widget([
                        'model' => $applicant,
                        'attributes' => [
                            ['attribute' => 'record_number', 'label' => Yii::t('frontend', 'Registration number')],
                            ['attribute' => 'title', 'label' => Yii::t('frontend', 'Full name')],
                            ['label' => Yii::t('frontend', 'Date of birth'), 'value' => $applicant->date_birth ? substr($applicant->date_birth, 0, 10) : null],
                            ['attribute' => 'birth_place', 'label' => Yii::t('frontend', 'Place of birth')],
                            ['label' => Yii::t('frontend', 'Gender'), 'value' => match ((int) $applicant->gender_status) {
                                Applicant::GENDER_STATUS_MALE => Yii::t('frontend', 'Male'),
                                Applicant::GENDER_STATUS_FEMALE => Yii::t('frontend', 'Female'),
                                default => null,
                            }],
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
<?php endif; ?>
<?= Html::a(Yii::t('frontend', 'Summary'), ['/registration/index', 'id' => $applicant->id]) ?>
