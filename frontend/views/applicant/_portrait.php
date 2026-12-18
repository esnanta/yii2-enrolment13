<?php

use yii\helpers\Html;

?>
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
    </div>
    <?php if ($editable): ?>
        <?= Html::beginForm(['upload-portrait', 'id' => $applicant->id], 'post', [
            'id' => 'registration-portrait', 'class' => 'enrolment-crud-form', 'enctype' => 'multipart/form-data',
        ]) ?>
        <?= Html::hiddenInput('expectedVersion', (string) $applicant->verlock) ?>
        <div class="card-body pt-0">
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
        <div class="card-footer">
            <?= Html::submitButton(Yii::t('frontend', $hasPortrait ? 'Replace photo' : 'Upload photo'), [
                'class' => 'btn btn-outline-primary btn-block',
            ]) ?>
        </div>
        <?= Html::endForm() ?>
    <?php endif; ?>
</section>
