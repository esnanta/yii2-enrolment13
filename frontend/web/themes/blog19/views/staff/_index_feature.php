<?php
use yii\helpers\Html;

?>

<?php
    $img = Html::img(str_replace('frontend', 'backend', $model->getImageUrl()), [
        'class'=>'img-responsive img-thumbnail margin-bottom-20',
        'style'=>'height:260px; width:260px'
    ],['alt' => $model->title]);
?>

<?php
    $model->instagram   = (empty($model->instagram)) ?      'NONE' : $model->instagram;
    $model->twitter     = (empty($model->twitter)) ?        'NONE' : $model->twitter;
    $model->google_plus = (empty($model->google_plus)) ?    'NONE' : $model->google_plus;
    $model->facebook    = (empty($model->facebook)) ?       'NONE' : $model->facebook;
?>

<div class="team-img">
        <?= $img; ?>
        <ul>
                <li><a href="#"><i class="icon-custom icon-sm rounded-x fa fa-link"></i></a></li>
<!--                <li><a href="#"><i class="icon-custom icon-sm rounded-x fa fa-twitter"></i></a></li>
                <li><a href="#"><i class="icon-custom icon-sm rounded-x fa fa-facebook"></i></a></li>
                <li><a href="#"><i class="icon-custom icon-sm rounded-x fa fa-google-plus"></i></a></li>-->
        </ul>
</div>
<h3><?= $model->title //Html::a($model->title, ['staff/view', 'id' => $model->id], ['class' => 'color-dark']) ?></h3>
<h4>/ <?= $model->employment->title;?></h4>
<p><?= $model->description ?></p>
