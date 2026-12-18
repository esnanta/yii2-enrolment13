<?php

use yii\helpers\Html;
use yii\web\View;

$this->params['breadcrumbs'] = [
    ['label' => Yii::t('frontend', 'Summary'), 'url' => ['view', 'id' => $applicant->id]],
    $this->title,
];
$this->params['printPreview'] = true;
$this->registerJs("document.getElementById('registration-print-button').addEventListener('click', () => window.print());", View::POS_END);
?>
<nav class="d-print-none d-flex justify-content-between align-items-center mb-2">
    <?= Html::a(Yii::t('frontend', 'Back to registration'), ['view', 'id' => $applicant->id], ['class' => 'btn btn-sm btn-secondary']) ?>
    <?= Html::button(Yii::t('frontend', 'Print'), ['id' => 'registration-print-button', 'class' => 'btn btn-sm btn-primary']) ?>
</nav>
<header class="registration-print-header registration-print-keep text-center">
    <?php if ($officeTitle): ?><p class="font-weight-bold text-uppercase mb-0"><?= Html::encode($officeTitle) ?></p><?php endif; ?>
    <h1><?= Html::encode($this->title) ?></h1>
    <?php if ($eventTitle): ?><p class="mb-0"><?= Html::encode($eventTitle) ?></p><?php endif; ?>
</header>
<div class="registration-print-identity registration-print-keep" id="registration-print-identity">
    <table class="registration-print-fields">
        <tbody>
        <tr><th><?= Html::encode(Yii::t('frontend', 'Registration number')) ?></th><td class="registration-print-number">: <?= Html::encode($applicant->record_number ?: '—') ?></td></tr>
        <tr><th><?= Html::encode(Yii::t('frontend', 'Full name')) ?></th><td>: <?= Html::encode($applicant->title ?: '—') ?></td></tr>
        <?php if ($applicant->date_final): ?>
            <tr><th><?= Html::encode(Yii::t('frontend', 'Finalized on')) ?></th><td>: <?= Html::encode(Yii::$app->formatter->asDatetime($applicant->date_final)) ?></td></tr>
        <?php endif; ?>
        </tbody>
    </table>
    <?php if ($hasPortrait): ?>
        <?= Html::img(['/applicant/portrait', 'id' => $applicant->id], ['class' => 'registration-print-photo', 'alt' => Yii::t('frontend', 'Applicant photo'), 'width' => 106, 'height' => 106]) ?>
    <?php else: ?>
        <div class="registration-print-photo registration-print-photo-empty"><?= Html::encode(Yii::t('frontend', 'No photo uploaded.')) ?></div>
    <?php endif; ?>
</div>
