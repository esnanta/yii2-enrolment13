<?php

use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;

$form = ActiveForm::begin([
    'id' => 'registration-detail',
    'action' => ['save', 'id' => $applicant->id, 'detailId' => $detail->id],
    'options' => ['class' => 'enrolment-crud-form', 'enctype' => 'multipart/form-data'],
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
            <div class="col-12">
                <?= $form->field($detail, 'document_id')
                    ->dropDownList($options['document_id'], ['prompt' => Yii::t('frontend', 'Select')])
                    ->label(Yii::t('frontend', 'Document type')) ?>
            </div>
        </div>
        <div class="form-group">
            <?= Html::label(Yii::t('frontend', 'PDF, JPG, or PNG document (maximum 5 MB)'), 'attachment') ?>
            <?= Html::fileInput('attachment', null, [
                'id' => 'attachment', 'class' => 'form-control-file', 'accept' => '.pdf,.jpg,.jpeg,.png',
            ]) ?>
        </div>
    </div>
    <?= $this->render('/registration/_formFooter', compact('applicant', 'detail')) ?>
</div>
<?php ActiveForm::end(); ?>
