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

$updateButton   = ($editMode == true) ? 
                                Html::a('<i class="glyphicon glyphicon-pencil"></i> Update', ['update-grade','id'=>$model->id,'title'=>$model->title], ['class' => 'btn btn-success']) 
                                :
                                '<button type="button" class="btn btn-md btn-success" disabled><i class="glyphicon glyphicon-pencil"></i> Update</button>';


if (!empty($checkApplicantGrade)){
    echo 'isi';
}
else{
    echo 'kosong';
};
?>
<div class="applicant-grade-index">

    <?php Pjax::begin(); echo GridView::widget([
        'dataProvider' => $dataProvider,
        'filterModel' => $searchModel,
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
        'floatHeader' => true,

        'panel' => [
            'heading' => '<h3 class="panel-title"><i class="glyphicon glyphicon-th-list"></i> '.Html::encode($this->title).' </h3>',
            'type' => 'info',
            'before' => $updateButton,          
            //'after' => Html::a('<i class="glyphicon glyphicon-repeat"></i> Reset List', ['index'], ['class' => 'btn btn-info']),
            'showFooter' => false
        ],
    ]); Pjax::end(); ?>

</div>
