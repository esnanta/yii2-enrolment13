<?php
use yii\helpers\Html;
?>

<div class="blog-thumb-v3">
    <small>
        <?php echo Html::a($model->category->title, ['category/view','id'=>$model->id]); ?>
        <?= ' / '.Yii::$app->formatter->format($model->create_time, 'date');?>         
    </small>
    <h3><?= Html::a($model->title, $model->getUrl()).' '; ?><?= $model->getLabel();?></h3>
</div>

<hr class="hr-xs">