<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
?>
<nav class="d-print-none d-flex justify-content-between align-items-center mb-4" aria-label="<?= Html::encode(Yii::t('frontend', 'Registration')) ?>">
    <?= Html::a(Yii::t('frontend', 'Back to registration'), ['view', 'id' => $applicant->id]) ?>
    <?= Html::button(Yii::t('frontend', 'Print'), ['id' => 'registration-print-button', 'class' => 'btn btn-primary']) ?>
</nav>
<header class="text-center border-bottom pb-3 mb-4 registration-print-keep">
    <h1 class="h3"><?= Html::encode($this->title) ?></h1>
    <?php if ($officeTitle): ?>
        <p class="h5 mb-1"><?= Html::encode($officeTitle) ?></p>
    <?php endif; ?>
    <?php if ($eventTitle): ?>
        <p class="mb-0"><?= Html::encode($eventTitle) ?></p>
    <?php endif; ?>
</header>
<div class="d-flex flex-wrap align-items-start mb-3 registration-print-keep" id="registration-print-identity">
    <?php if ($hasPortrait): ?>
        <?= Html::img(['portrait', 'id' => $applicant->id], [
            'class' => 'registration-print-photo border rounded mr-3 mb-2',
            'alt' => Yii::t('frontend', 'Applicant photo'),
        ]) ?>
    <?php endif; ?>
    <div class="flex-grow-1">
        <?= DetailView::widget([
            'model' => $applicant,
            'options' => ['class' => 'table table-sm table-bordered mb-0'],
            'attributes' => [
                ['attribute' => 'record_number', 'label' => Yii::t('frontend', 'Registration number')],
                ['attribute' => 'title', 'label' => Yii::t('frontend', 'Full name')],
                ['attribute' => 'date_final', 'label' => Yii::t('frontend', 'Finalized on'), 'format' => 'datetime'],
            ],
        ]) ?>
    </div>
</div>
