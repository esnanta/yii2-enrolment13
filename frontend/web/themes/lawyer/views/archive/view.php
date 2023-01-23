<?php
use yii\helpers\Html;
use kartik\detail\DetailView;
use kartik\widgets\FileInput;
/**
 * @var yii\web\View $this
 * @var backend\models\Archive $model
 */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Archives', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="archive-view">

    <?= DetailView::widget([
        'model' => $model,
        'condensed' => false,
        'hover' => true,
        'mode' => Yii::$app->request->get('edit') == 't' ? DetailView::MODE_EDIT : DetailView::MODE_VIEW,
        'panel' => [
            'heading' => $this->title,
            'type' => DetailView::TYPE_DEFAULT,
        ],
        'attributes' => [        
            'title',
            [
                'attribute'=>'description', 
                'format'=>'html',
                'type'=>DetailView::INPUT_TEXT, 
            ], 
        ],
        'deleteOptions' => [
            'url' => ['delete', 'id' => $model->id],
        ],
        'enableEditMode' => false,
    ]) ?>

    
    <?php 
        $downloadLink = Html::a('DOWNLOAD', ['archive/download','id'=>$model->id,'title'=>$model->title],['class'=>'btn-u btn-u-md btn-u-dark']);
        echo str_replace('frontend', 'backend', $downloadLink);
    ?>
</div>
