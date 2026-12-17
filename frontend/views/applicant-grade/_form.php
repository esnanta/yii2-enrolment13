<?php

use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;

$form = ActiveForm::begin([
    'id' => 'registration-detail',
    'action' => ['save', 'id' => $applicant->id, 'detailId' => $detail->id],
    'options' => ['class' => 'enrolment-crud-form'],
]);
?>
<div class="card">
    <div class="card-body">
        <?= Html::hiddenInput('expectedVersion', (string) $applicant->verlock) ?>
        <?php if (!$detail->isNewRecord): ?>
            <?= Html::hiddenInput('detailVersion', (string) $detail->verlock) ?>
        <?php endif; ?>
        <?= $form->errorSummary($detail) ?>
        <div class="row">
            <div class="col-md-6">
                <?= $form->field($detail, 'semester_id')
                    ->dropDownList($options['semester_id'], ['disabled' => true])
                    ->label(Yii::t('frontend', 'Semester')) ?>
            </div>
            <div class="col-md-6">
                <?= $form->field($detail, 'course_id')
                    ->dropDownList($options['course_id'], ['disabled' => true])
                    ->label(Yii::t('frontend', 'Course')) ?>
            </div>
            <div class="col-12">
                <?= $form->field($detail, 'grade')->textInput(['inputmode' => 'decimal'])
                    ->label(Yii::t('frontend', 'Grade')) ?>
            </div>
        </div>
    </div>
    <?= $this->render('/registration/_formFooter', compact('applicant', 'detail') + ['cancelRoute' => ['index', 'id' => $applicant->id, 'courseId' => $detail->course_id]]) ?>
</div>
<?php ActiveForm::end(); ?>
