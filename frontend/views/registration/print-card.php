<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = Yii::t('frontend', 'Participant card');
?>
<article id="registration-print-card">
    <?= $this->render('_print-identity', compact('applicant', 'eventTitle', 'officeTitle', 'hasPortrait')) ?>

    <?php foreach ($schools as $school): ?>
        <?= DetailView::widget([
            'model' => $school,
            'options' => ['class' => 'table table-sm table-bordered registration-print-keep'],
            'attributes' => [
                ['attribute' => 'title', 'label' => Yii::t('frontend', 'Previous school')],
                ['label' => Yii::t('frontend', 'Education level'), 'value' => $school->educationalStage?->title],
                ['attribute' => 'national_registration_number', 'label' => Yii::t('frontend', 'National student number (NISN)')],
            ],
        ]) ?>
    <?php endforeach; ?>

    <section class="border rounded p-3 registration-print-keep">
        <h2 class="h5"><?= Html::encode(Yii::t('frontend', 'Supervisor verification')) ?></h2>
        <div class="registration-print-signature"></div>
        <p class="mb-0"><?= Html::encode(Yii::t('frontend', 'Admissions committee signature')) ?></p>
    </section>
</article>
