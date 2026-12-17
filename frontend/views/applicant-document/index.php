<?php

use common\models\RegistrationDocuments;
use yii\helpers\Html;

$downloads = [];
foreach ($rows as $row) {
    if (RegistrationDocuments::isManaged($row->file_name)) {
        $downloads[$row->id] = Html::a(Yii::t('frontend', 'Download'), [
            'download', 'id' => $applicant->id, 'detailId' => $row->id,
        ], ['class' => 'ml-2']);
    }
}
$attachment = Html::tag('div',
    Html::label(Yii::t('frontend', 'PDF, JPG, or PNG document (maximum 5 MB)'), 'attachment')
    . Html::fileInput('attachment', null, [
        'id' => 'attachment', 'class' => 'form-control-file', 'accept' => '.pdf,.jpg,.jpeg,.png',
    ]),
    ['class' => 'form-group']
);

$this->title = $title;
$labels = [
    'document_id' => Yii::t('frontend', 'Document type'),
];
echo $this->render('/registration/_details', compact(
    'context', 'title', 'applicant', 'rows', 'detail', 'fields', 'summaryFields', 'options', 'editable', 'labels',
    'downloads', 'attachment'
));
