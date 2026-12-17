<?php

use yii\widgets\DetailView;

$section = Yii::t('frontend', 'Grade');
$this->title = Yii::t('frontend', '{section} details', ['section' => $section]);
$this->params['breadcrumbs'] = [
    ['label' => $section, 'url' => ['index', 'id' => $applicant->id]],
    Yii::t('frontend', 'Detail'),
];
?>
<?= $this->render('/registration/_context', $context) ?>
<div class="card">
    <?= $this->render('/registration/_detailToolbar', compact('applicant', 'detail', 'editable')) ?>
    <div class="card-body table-responsive">
        <?= DetailView::widget([
            'model' => $detail,
            'options' => ['class' => 'table table-striped table-bordered detail-view enrolment-crud-detail'],
            'attributes' => [
                [
                    'attribute' => 'semester_id',
                    'label' => Yii::t('frontend', 'Semester'),
                    'value' => $options['semester_id'][$detail->semester_id] ?? null,
                ],
                [
                    'attribute' => 'course_id',
                    'label' => Yii::t('frontend', 'Course'),
                    'value' => $options['course_id'][$detail->course_id] ?? null,
                ],
                ['attribute' => 'grade', 'label' => Yii::t('frontend', 'Grade'), 'format' => ['decimal', 2]],
            ],
        ]) ?>
    </div>
</div>
