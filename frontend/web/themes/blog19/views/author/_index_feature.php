<?php
use yii\helpers\Html;

?>

<?php
    $img = Html::img(str_replace('frontend', 'backend', $model->getImageUrl()), [
        'class'=>'img-responsive img-thumbnail margin-bottom-20',
        //'style'=>'height:260px; width:260px'
        'style'=>'width:165px;height:165px'
    ],['alt' => $model->title]);
?>

<div class="team-img">
    <?= $img; ?>
    <ul>
        <li><?= Html::a('<i class="icon-custom icon-sm rounded-x fa fa-link"></i>', ['author/view', 'id' => $model->id,'title'=>$model->title]) ?></li>
    </ul>               
</div>                
<h3><small><?= $model->title ?></small></h3>
<h4>/ <small><?= (!empty($model->ranking_id)) ? $model->ranking->title:'-'; ?></small></h4>
<p><small><?php $model->email ?></small></p>  



