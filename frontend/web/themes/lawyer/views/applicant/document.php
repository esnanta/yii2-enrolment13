<?php

use kartik\detail\DetailView;
use kartik\widgets\FileInput;
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var \common\models\ApplicantDocument $model
 */

$this->title = 'Data Dokumen '.$model->applicant->title;
//$this->params['breadcrumbs'][] = ['label' => 'Applicant Documents', 'url' => ['index']];
//$this->params['breadcrumbs'][] = $this->title;
$editText = ($editMode==true) ? '<strong class="hidden-print">Edit</strong>':'Finalisasi '.Yii::$app->formatter->format($model->applicant->date_final, 'datetime');

$deleteAsset = Html::a('<i class="fa fa-trash"></i> Delete File', ['applicant/delete-document','id' => $model->id, 'title' => $model->title],
                    ['class' => 'btn btn-md btn-primary', 'data-confirm' => "Delete Asset?", 
                    'data-method' => 'POST', 'title' => 'Delete Asset?']);
?>

<div class="applicant-document-view">

    <?= DetailView::widget([
        'model' => $model,
        'condensed' => false,
        'hover' => true,
        'mode' => Yii::$app->request->get('edit') == 't' ? DetailView::MODE_EDIT : DetailView::MODE_VIEW,
        'panel' => [
            'heading' => '<span style="color:white">'.$this->title.'</span>',
            'type' => DetailView::TYPE_DANGER,
        ],
        'buttons1' => $editText.'{update}',
        'attributes' => [
            [
                'columns' => [
                    [
                        'attribute'=>'document_id',
                        'format'=>'html',
                        'value'=>(!empty($model->document_id)) ? $model->document->title:'-',
                        'type'=>DetailView::INPUT_DROPDOWN_LIST,
                        'options' => ['id' => 'document_id', 'prompt' => '', 'disabled'=>true],
                        'items' => $documentList,
                        'widgetOptions'=>[
                            'data'=>$documentList,
                        ],
                        'valueColOptions'=>['style'=>'width:30%']
                    ],
                    [
                        'attribute'=>'file_name',
                        'format'=>'html',
                        'value'=>(!empty($model->file_name)) ?
                                        Html::a('DOWNLOAD', ['applicant/download','id'=>$model->id,'title'=>$model->title],['class'=>'btn-u btn-u-md btn-u-dark'])
                                        :'-',
                        'options' => ['prompt' => '', 'disabled'=>true],
                        'type'=>DetailView::INPUT_TEXT,
                        'valueColOptions'=>['style'=>'width:30%']
                    ],
                ],
            ],    
            [
                'attribute' => 'asset',
                'value' => $model->file_name,
                'format'=>'html',
                'type'=>DetailView::INPUT_WIDGET,
                'widgetOptions'=>[
                    'class'=> FileInput::classname(),
                ] ,
            ],
        ],
        'deleteOptions' => [
            'url' => ['delete', 'id' => $model->id],
        ],
        'enableEditMode' => $editMode,
    ]) ?>

        <?php
            if(!empty($model->file_name)){
                echo '<br>'.$deleteAsset;
            
                $assetUrl   = $model->getAssetUrl();
                $tmp        = explode('.', $model->asset);
                $ext        = end($tmp);

                if($ext=='jpg'||$ext=='jpeg'||$ext=='png'||$ext=='gif'){
                    echo Html::img(str_replace('frontend', 'backend', $assetUrl), ['class' => 'img-fluid']);
        ?>

        <?php
                } else {
                    echo \lesha724\documentviewer\ViewerJsDocumentViewer::widget([
                        'url'=> $assetUrl,//url на ваш документ
                        //'url'=> 'www.hubunganinternasional.id/main/admin/uploads/archive/sA9CMQGWN_JbpSHqt2lsIrMLkc9Cxfl6.docx',//url на ваш документ
                        'width'=>'100%',
                        'height'=>'300px',
                        //https://geektimes.ru/post/111647/
                    ]);
                }
            }
        ?>
</div>
