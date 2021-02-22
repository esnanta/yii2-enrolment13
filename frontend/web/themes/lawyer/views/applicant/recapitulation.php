<?php

use yii\helpers\Html;
use kartik\grid\GridView;
use yii\widgets\Pjax;

/**
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var backend\models\ApplicantGradeSearch $searchModel
 */

$this->title = 'Applicant Grades';
//$this->params['breadcrumbs'][] = $this->title;
?>
<div class="applicant-grade-index">

    <?php Pjax::begin(); echo GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
        'export' => false,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            [
                'attribute'=>'course_id', 
                'vAlign'=>'middle',
                //'width'=>'180px',
                'value'=>function ($model, $key, $index, $widget) { 
                    return ($model->course_id!=null) ? $model->course->title:'';
                },
                'filterType'=>GridView::FILTER_SELECT2,
                'filter'=>$courseList, 
                'filterWidgetOptions'=>[
                    'pluginOptions'=>['allowClear'=>true],
                ],
                'filterInputOptions'=>['placeholder'=>''],
                'format'=>'raw'
            ],  
            [
                'attribute'=>'semester_id', 
                'vAlign'=>'middle',
                //'width'=>'180px',
                'value'=>function ($model, $key, $index, $widget) { 
                    return ($model->semester_id!=null) ? Html::a($model->semester->title, ['/applicant/semester','id'=>$model->semester_id,'title'=>$model->title]) :'';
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
        'floatHeader' => true,

        'panel' => [
            'heading' => '<h3 class="panel-title"><i class="glyphicon glyphicon-user"></i> <span style="color:white">['.$applicant->record_number.']</span> '.$applicant->title.' </h3>',
            'type' => GridView::TYPE_DANGER,
            'before' => '<h3>Rata-rata : <span class="label label-primary" style="font-size:16pt">'.$applicant->sumAverage().'</span></h3>',          
            //'after' => Html::a('<i class="glyphicon glyphicon-repeat"></i> Reset List', ['index'], ['class' => 'btn btn-info']),
            'showFooter' => false
        ],
    ]); Pjax::end(); ?>

</div>
