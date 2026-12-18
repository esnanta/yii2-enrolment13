<?php

use common\models\RegistrationDocuments;
use rmrevin\yii\fontawesome\FAS;
use yii\helpers\Html;
use yii\widgets\DetailView;

$section = Yii::t('frontend', 'Document');
$this->title = Yii::t('frontend', '{section} details', ['section' => $section]);
$this->params['breadcrumbs'] = [
    ['label' => $section, 'url' => ['index', 'id' => $applicant->id]],
    Yii::t('frontend', 'Detail'),
];
$download = RegistrationDocuments::isManaged($detail->file_name)
    ? Html::a(FAS::icon('download') . ' ' . Yii::t('frontend', 'Download'),
        ['download', 'id' => $applicant->id, 'detailId' => $detail->id], ['class' => 'btn btn-primary my-1'])
    : '';
?>
<?= $this->render('/registration/_context', $context) ?>
<div class="card">
    <?= $this->render('/registration/_detailToolbar', compact('applicant', 'detail', 'editable', 'download')) ?>
    <div class="card-body table-responsive">
        <?= DetailView::widget([
            'model' => $detail,
            'options' => ['class' => 'table table-striped table-bordered detail-view enrolment-crud-detail'],
            'attributes' => [
                [
                    'attribute' => 'document_id',
                    'label' => Yii::t('frontend', 'Document type'),
                    'value' => $options['document_id'][$detail->document_id] ?? null,
                ],
            ],
        ]) ?>
    </div>
</div>
