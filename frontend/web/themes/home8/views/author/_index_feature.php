<?php
use yii\helpers\Html;

?>

<?php
    $img = Html::img(str_replace('frontend', 'backend', $model->getImageUrl()), [
        'class'=>'img-responsive margin-bottom-20',
        'style'=>'height:260px; width:260px'
    ],['alt' => $model->title]);
?>

<div class="team-img">
    <?= $img; ?>
    <ul>
        <li><?= Html::a('<i class="icon-custom icon-sm rounded-x fa fa-link"></i>', ['author/view', 'id' => $model->id]) ?></li>
    </ul>               
</div>                
<h3><?= $model->title //Html::a($model->title, ['staff/view', 'id' => $model->id], ['class' => 'color-dark']) ?></h3>
<h4>/ <?= $model->email ?></h4>
<p><?= $model->description ?></p>  



