<?php

use common\models\RegistrationDetails;
use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;
use yii\widgets\DetailView;

?>
<?= $this->render('/registration/_context', $context) ?>
<p><?= Html::a(Yii::t('frontend', 'Back to registration'), ['/registration/view', 'id' => $applicant->id]) ?></p>
<h1><?= Html::encode($title) ?></h1>
<?php if ($rows !== []): ?>
<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
            <tr>
                <?php foreach ($summaryFields as $field): ?>
                    <th scope="col"><?= Html::encode($labels[$field] ?? $detail->getAttributeLabel($field)) ?></th>
                <?php endforeach; ?>
                <th scope="col"><?= Html::encode(Yii::t('frontend', 'Actions')) ?></th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <?php foreach ($summaryFields as $field): ?>
                        <td><?= Html::encode($options[$field][$row->$field] ?? $row->$field) ?></td>
                    <?php endforeach; ?>
                    <td>
                        <?= Html::a($editable ? Yii::t('frontend', 'Edit') : Yii::t('frontend', 'View'), ['index', 'id' => $applicant->id, 'detailId' => $row->id]) ?>
                        <?= $downloads[$row->id] ?? '' ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php else: ?>
    <p><?= Html::encode(Yii::t('frontend', 'No data yet.')) ?></p>
<?php endif; ?>

<?php if ($editable): ?>
<div class="card">
    <div class="card-body">
        <h2 class="h5"><?= Html::encode($detail->isNewRecord ? Yii::t('frontend', 'Add data') : Yii::t('frontend', 'Edit data')) ?></h2>
        <?php $form = ActiveForm::begin([
            'id' => 'registration-detail',
            'action' => ['save', 'id' => $applicant->id, 'detailId' => $detail->id],
            'options' => isset($attachment) ? ['enctype' => 'multipart/form-data'] : [],
        ]); ?>
        <?= Html::hiddenInput('expectedVersion', (string) $applicant->verlock) ?>
        <?php if (!$detail->isNewRecord): ?>
            <?= Html::hiddenInput('detailVersion', (string) $detail->verlock) ?>
        <?php endif; ?>
        <?= $form->errorSummary($detail) ?>
        <?php foreach ($fields as $field): ?>
            <?php $input = $form->field($detail, $field)->label($labels[$field] ?? $detail->getAttributeLabel($field)); ?>
            <?php if (isset($options[$field])): ?>
                <?= $input->dropDownList($options[$field], ['prompt' => Yii::t('frontend', 'Select')]) ?>
            <?php elseif (in_array($field, RegistrationDetails::DATE_FIELDS, true)): ?>
                <?= $input->input('date', ['value' => is_string($detail->$field) ? substr($detail->$field, 0, 10) : null]) ?>
            <?php elseif ($field === 'description'): ?>
                <?= $input->textarea(['rows' => 3]) ?>
            <?php else: ?>
                <?= $input->textInput($field === 'grade' ? ['inputmode' => 'decimal'] : []) ?>
            <?php endif; ?>
        <?php endforeach; ?>
        <?= $attachment ?? '' ?>
        <?= Html::submitButton(Yii::t('frontend', 'Save'), ['class' => 'btn btn-primary']) ?>
        <?php if (!$detail->isNewRecord): ?>
            <?= Html::a(Yii::t('frontend', 'Add another entry'), ['index', 'id' => $applicant->id], ['class' => 'btn btn-link']) ?>
        <?php endif; ?>
        <?php ActiveForm::end(); ?>
    </div>
</div>
<?php elseif (!$detail->isNewRecord): ?>
    <?= DetailView::widget([
        'model' => $detail,
        'attributes' => array_map(static fn (string $field): array => [
            'attribute' => $field,
            'label' => $labels[$field] ?? $detail->getAttributeLabel($field),
            'value' => $options[$field][$detail->$field] ?? $detail->$field,
            'format' => in_array($field, RegistrationDetails::DATE_FIELDS, true) ? 'date' : 'text',
        ], $fields),
    ]) ?>
<?php endif; ?>
