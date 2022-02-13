<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\widgets\Pjax;

/**
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var backend\models\ApplicantGradeSearch $searchModel
 */

$this->title = 'Nilai Raport';
//$this->params['breadcrumbs'][] = $this->title;

$updateButton   = ($editMode == true) ? 
                                Html::a('<i class="glyphicon glyphicon-pencil"></i> Update', ['update-grade','id'=>$model->id,'title'=>$model->title], ['class' => 'btn btn-primary']) 
                                :
                                '<button type="button" class="btn btn-md btn-success" disabled><i class="glyphicon glyphicon-pencil"></i> Update</button>';
?>
<div class="applicant-grade-index">

    <?php Pjax::begin(); echo GridView::widget([
        'dataProvider' => $dataProvider,
        //'filterModel' => $searchModel,
        'export' => false,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'title',
            [
                'attribute'=>'semester_id', 
                'vAlign'=>'middle',
                'width'=>'180px',
                'value'=>function ($model, $key, $index, $widget) { 
                    return ($model->semester_id!=null) ? $model->semester->title:'';
                },
                'filterType'=>GridView::FILTER_SELECT2,
                'filter'=>$semesterList, 
                'filterWidgetOptions'=>[
                    'pluginOptions'=>['allowClear'=>true],
                ],
                'filterInputOptions'=>['placeholder'=>''],
                'format'=>'raw'
            ],            
            [
                'attribute' => 'grade',
                'width'=>'180px',
                'format' => ['html'],
                'value'=>function ($model, $key, $index, $widget) { 
                    return ($model->grade<=0) ? '<div class="label label-danger">Unset</div>':Yii::$app->formatter->asDecimal($model->grade);
                },                
            ],                         
        ],
                        
        'responsive' => true,
        'hover' => true,
        'condensed' => true,
        'floatHeader' => false,

        'bordered' => true,
        'striped' => false,
        'responsiveWrap' => false,

        'panel' => [
            'heading' => '<h3 class="panel-title"><i class="glyphicon glyphicon-th-list"></i> '.'<span style="color:white">'.$this->title.'</span>'.'</h3>',
            'type' => GridView::TYPE_DANGER,
            //'before' => $updateButton,          
            'after' => '<span class="pull pull-right">'.$updateButton.'</span>',
            'showFooter' => false
        ],
    ]); Pjax::end(); ?>

</div>
