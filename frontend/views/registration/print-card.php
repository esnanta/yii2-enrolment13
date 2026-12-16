<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = Yii::t('frontend', 'Participant card');
?>
<article id="registration-print-card" class="registration-print-sheet mx-auto bg-white border rounded p-3 p-md-5">
    <?= $this->render('_print-identity', compact('applicant', 'eventTitle', 'officeTitle', 'hasPortrait')) ?>

    <?php foreach ($schools as $school): ?>
        <?= DetailView::widget([
            'model' => $school,
            'options' => ['tag' => 'dl', 'class' => 'row registration-print-details mx-0 mb-3 py-2 border rounded registration-print-keep'],
            'template' => '<div class="col-sm-4"><dt class="registration-print-label">{label}</dt><dd>{value}</dd></div>',
            'attributes' => [
                ['attribute' => 'title', 'label' => Yii::t('frontend', 'Previous school')],
                ['label' => Yii::t('frontend', 'Education level'), 'value' => $school->educationalStage?->title],
                ['attribute' => 'national_registration_number', 'label' => Yii::t('frontend', 'National student number (NISN)')],
            ],
        ]) ?>
    <?php endforeach; ?>

    <section class="border rounded p-3 mt-4 registration-print-keep">
        <h2 class="h6 font-weight-bold mb-3"><?= Html::encode(Yii::t('frontend', 'Supervisor verification')) ?></h2>
        <div class="row justify-content-end">
            <div class="col-10 col-sm-5 text-center">
                <div class="registration-print-signature border-bottom"></div>
                <p class="registration-print-label mb-0 mt-2"><?= Html::encode(Yii::t('frontend', 'Admissions committee signature')) ?></p>
            </div>
        </div>
    </section>
</article>
