<?php
use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var yii\data\ActiveDataProvider $dataProvider
 * @var backend\models\StaffSearch $searchModel
 */

$this->title = 'Staff';
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="heading heading-v4 margin-bottom-40">
    <h2>Meet Our Team</h2>
</div>

<div class="team-v1">

    <?php

    $counter = 1;
    $limit = 4;

    $tagUlOpen  = '<ul class="list-unstyled row">';
    $tagUlClose = '</ul>';

    foreach ($dataProvider->getModels() as $i=>$model) {
        $img = Html::img(str_replace('frontend', 'backend', $model->getImageUrl()), [
            'class'=>'img-responsive img-thumbnail  margin-bottom-20',
            'style'=>'height:260px; width:260px'
        ],['alt' => $model->title]);

        if(($i+1)==$counter){
            echo $tagUlOpen;
            $counter=$counter+4;
        }
    ?>

        <li class="col-sm-3 col-xs-12 md-margin-bottom-60">
            <div class="team-img">
                <?= $img; ?>
                <ul>
                    <li><a href="#"><i class="icon-custom icon-sm rounded-x fa fa-link"></i></a></li>
                </ul>
            </div>
            <h3><?= $model->title //Html::a($model->title, ['staff/view', 'id' => $model->id], ['class' => 'color-dark']) ?></h3>
            <h4>/ <?= $model->description ?></h4>
            <p><?= $model->employment->title;?></p>
        </li>

    <?php
        if(($i+1)==$limit){
            echo $tagUlClose;
            echo '<hr>';
            $limit=$limit+4;
        }
    }
    ?>

</div>