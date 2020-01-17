<?php
use yii\helpers\Html;
?>

<?php
    $modelBlogs    = $dataProvider->getModels();  
    
    foreach ($modelBlogs as $model) {
?>

        <?php 
            $img = Html::img(str_replace('frontend', 'backend', $model->getImageUrl()), ['class' => 'img-fluid'])   
        ?>
        
        <div class="col-lg-6 col-12 text-center" >
            <div class="album-cover">
                <?= Html::a($img, $model->getUrl()) ?>
                <div class="desc">
                    <h4><small><?= Html::a($model->title, $model->getUrl()) ?></small></h4>
                    <p><?=$model->description;?></p>
                </div>
            </div>
        </div>

<?php
    }
?>



        
