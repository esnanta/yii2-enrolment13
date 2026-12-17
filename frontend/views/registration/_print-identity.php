<?php

use yii\helpers\Html;
?>
<nav class="d-print-none d-flex flex-wrap justify-content-between align-items-center mb-3" aria-label="<?= Html::encode(Yii::t('frontend', 'Registration')) ?>">
    <?= Html::a(Yii::t('frontend', 'Back to registration'), ['view', 'id' => $applicant->id], [
        'class' => 'btn btn-sm btn-outline-secondary mr-2 mb-2',
    ]) ?>
    <?= Html::button(Yii::t('frontend', 'Print'), [
        'id' => 'registration-print-button', 'class' => 'btn btn-sm btn-primary mb-2',
    ]) ?>
</nav>
<header class="registration-print-header registration-print-keep pb-3 mb-4">
    <?php if ($officeTitle): ?>
        <p class="registration-print-label font-weight-bold text-uppercase mb-1"><?= Html::encode($officeTitle) ?></p>
    <?php endif; ?>
    <h1 class="h3 font-weight-bold mb-1"><?= Html::encode($this->title) ?></h1>
    <?php if ($eventTitle): ?>
        <p class="registration-print-label mb-0"><?= Html::encode($eventTitle) ?></p>
    <?php endif; ?>
</header>
<div class="row align-items-center mx-0 mb-4 p-3 border rounded registration-print-keep" id="registration-print-identity">
    <?php if ($hasPortrait): ?>
        <div class="col-auto pl-0">
            <?= Html::img(['/applicant/portrait', 'id' => $applicant->id], [
                'class' => 'registration-print-photo border rounded',
                'alt' => Yii::t('frontend', 'Applicant photo'),
                'width' => 117,
                'height' => 117,
            ]) ?>
        </div>
    <?php endif; ?>
    <dl class="col mb-0 px-0">
        <dt class="registration-print-label"><?= Html::encode(Yii::t('frontend', 'Registration number')) ?></dt>
        <dd class="registration-print-number font-weight-bold mb-2"><?= Html::encode($applicant->record_number ?: '—') ?></dd>
        <dt class="registration-print-label"><?= Html::encode(Yii::t('frontend', 'Full name')) ?></dt>
        <dd class="font-weight-bold mb-1"><?= Html::encode($applicant->title ?: '—') ?></dd>
        <?php if ($applicant->date_final): ?>
            <dt class="registration-print-label d-inline"><?= Html::encode(Yii::t('frontend', 'Finalized on')) ?></dt>
            <dd class="registration-print-label d-inline ml-1"><?= Html::encode(Yii::$app->formatter->asDatetime($applicant->date_final)) ?></dd>
        <?php endif; ?>
    </dl>
</div>
