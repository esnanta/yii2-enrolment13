<?php
use yii\helpers\Html;

?>

<?php
    $img = Html::img(str_replace('frontend', 'backend', $model->getImageUrl()), ['class'=>'img-responsive full-width'],['alt' => 'alt image']);
?>


<div class="thumbnail-style">

    <?= $img; ?>
    <h3><?= Html::a($model->title, ['author/view', 'id' => $model->id], ['class' => '']) ?> <small><?=$model->email;?></small></h3>
    <p><?= $model->description?></p>


</div>