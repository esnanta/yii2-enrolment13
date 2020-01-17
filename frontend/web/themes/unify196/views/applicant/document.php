<?php

use yii\helpers\Html;
use kartik\detail\DetailView;
use kartik\datecontrol\DateControl;
use kartik\widgets\FileInput;
/**
 * @var yii\web\View $this
 * @var backend\models\ApplicantDocument $model
 */

$this->title = 'Data Dokumen '.$model->applicant->title;
$this->params['breadcrumbs'][] = ['label' => 'Applicant Documents', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="applicant-document-view">

    <?= DetailView::widget([
        'model' => $model,
        'condensed' => false,
        'hover' => true,
        'mode' => Yii::$app->request->get('edit') == 't' ? DetailView::MODE_EDIT : DetailView::MODE_VIEW,
        'panel' => [
            'heading' => $this->title,
            'type' => DetailView::TYPE_INFO,
        ],
        'attributes' => [
            'id',
            'applicant_id',
            'document_id',
            'title',
            'file_name',
            'document_status',
            'description:ntext',
            
            
            [
                'attribute' => 'asset',
                'value' => ($model->getAssetUrl()),
                'format' => ['image',['width'=>'100%','height'=>'100%']],

                'type'=>DetailView::INPUT_WIDGET, 
                'widgetOptions'=>[
                    'class'=> FileInput::classname(),
                ]           
            ],            
                        
            
            'create_time:datetime',
            'update_time:datetime',
            'create_by',
            'update_by',
            'verlock',
        ],
        'deleteOptions' => [
            'url' => ['delete', 'id' => $model->id],
        ],
        'enableEditMode' => true,
    ]) ?>

</div>
