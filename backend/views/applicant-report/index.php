<?php

use backend\models\ApplicantReport;
use yii\bootstrap4\ActiveForm;
use yii\grid\GridView;
use yii\helpers\Html;

$this->title = Yii::t('backend', 'Applicant report');
$this->params['breadcrumbs'][] = $this->title;
$filters = [
    'final_status' => 'Finalization',
    'approval_status' => 'Approval',
    'gender_status' => 'Gender',
];
?>
<div class="card">
    <div class="card-body">
        <?php $form = ActiveForm::begin(['method' => 'get', 'action' => ['index'], 'id' => 'applicant-report-filter']); ?>
        <?= $form->errorSummary($report) ?>
        <div class="row">
            <div class="col-md-3">
                <?= $form->field($report, 'event_id')->dropDownList($events, ['prompt' => Yii::t('backend', 'All events')])
                    ->label(Yii::t('backend', 'Event')) ?>
            </div>
            <?php foreach ($filters as $attribute => $label): ?>
                <div class="col-md-3">
                    <?= $form->field($report, $attribute)->dropDownList(ApplicantReport::statusOptions($attribute), [
                        'prompt' => Yii::t('backend', 'All'),
                    ])->label(Yii::t('backend', $label)) ?>
                </div>
            <?php endforeach; ?>
            <div class="col-md-3">
                <?= $form->field($report, 'record_from')->textInput(['maxlength' => 15])
                    ->label(Yii::t('backend', 'First record number')) ?>
            </div>
            <div class="col-md-3">
                <?= $form->field($report, 'record_to')->textInput(['maxlength' => 15])
                    ->label(Yii::t('backend', 'Last record number')) ?>
            </div>
        </div>
        <?= Html::submitButton(Yii::t('backend', 'Search'), ['class' => 'btn btn-primary']) ?>
        <?php ActiveForm::end(); ?>
    </div>
</div>

<?php if ($dimensions !== null): ?>
    <section class="card" aria-labelledby="applicant-export-summary">
        <div class="card-body">
            <h2 class="h5" id="applicant-export-summary"><?= Html::encode(Yii::t('backend', 'Excel export summary')) ?></h2>
            <dl class="row mb-1">
                <?php foreach ([
                    'records' => 'Matching applicants',
                    'rows' => 'Rows including header',
                    'columns' => 'Export columns',
                    'cells' => 'Excel cells',
                    'maxRecords' => 'Maximum applicants per export',
                    'maxCells' => 'Maximum Excel cells',
                ] as $key => $label): ?>
                    <dt class="col-sm-7"><?= Html::encode(Yii::t('backend', $label)) ?></dt>
                    <dd class="col-sm-5" data-dimension="<?= Html::encode($key) ?>">
                        <?= Yii::$app->formatter->asInteger($dimensions[$key]) ?>
                    </dd>
                <?php endforeach; ?>
            </dl>
            <?php if ($dimensions['allowed']): ?>
                <?= Html::beginForm(['download'], 'post', ['id' => 'applicant-export']) ?>
                <?php foreach ($report->attributes as $name => $value): ?>
                    <?= Html::hiddenInput(Html::getInputName($report, $name), $value) ?>
                <?php endforeach; ?>
                <?= Html::submitButton(Yii::t('backend', 'Download Excel'), ['class' => 'btn btn-outline-primary']) ?>
                <?= Html::endForm() ?>
            <?php else: ?>
                <p class="mb-0"><?= Html::encode(Yii::t('backend', $dimensions['records'] === 0
                    ? 'No applicants found.' : 'Narrow the filters to export within the Excel limits.')) ?></p>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>

<div class="table-responsive">
    <?= GridView::widget([
        'dataProvider' => $provider,
        'emptyText' => Yii::t('backend', 'No applicants found.'),
        'columns' => [
            'record_number',
            'title:text:' . Yii::t('backend', 'Name'),
            'event.title:text:' . Yii::t('backend', 'Event'),
            ...array_map(static fn (string $attribute, string $label): array => [
                'attribute' => $attribute,
                'label' => Yii::t('backend', $label),
                'value' => static fn ($model) => ApplicantReport::statusOptions($attribute)[$model->$attribute] ?? null,
            ], array_keys($filters), array_values($filters)),
        ],
    ]) ?>
</div>
