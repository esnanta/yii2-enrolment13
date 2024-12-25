<?php

use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var \common\models\Staff $model
 */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Staff', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?php
    $img = Html::img(str_replace('frontend', 'backend', $model->getImageUrl()), ['class'=>'img-responsive img-thumbnail','style'=>'width:100%;height:100%'],['alt' => 'alt image']);
?>


<div class="panel panel-default-dark">
    <div class="panel-heading">
        <h3 class="panel-title"><i class="fa fa-user"></i><?=$model->title;?></h3>
    </div>
    
    <div class="panel-body">
        <div class="col-md-3">
            <?= $img; ?>            
        </div>
        <div class="col-md-9">
            <div class="shadow-wrapper">
                <blockquote class="hero box-shadow shadow-effect-2">
                    <p>
                        <?=$model->description;?>
                    </p>
                </blockquote>                
            </div> 
            <h4>
                <ul class="social-icons social-icons-color pull-right">
                    
                    <?php
                        $model->instagram   = (empty($model->instagram)) ? NULL : $model->instagram;
                        $model->twitter     = (empty($model->twitter)) ? NULL : $model->twitter;
                        $model->google_plus = (empty($model->google_plus)) ? NULL : $model->google_plus;
                        $model->facebook    = (empty($model->facebook)) ? NULL : $model->facebook;
                    ?>                    
                    
                    <li>Media Sosial : </li>
                    <li><?= Html::a('<i class="fa fa-instagram"></i>', $model->instagram,['class'=>'rounded-x social_instagram','data-original-title'=>'Instagram'])?></li>    
                    <li><?= Html::a('<i class="fa fa-twitter"></i>', $model->twitter,['class'=>'rounded-x social_twitter','data-original-title'=>'Twitter'])?></li>        
                    <li><?= Html::a('<i class="fa fa-google-plus"></i>', $model->google_plus,['class'=>'rounded-x social_googleplus','data-original-title'=>'Google+'])?></li>       
                    <li><?= Html::a('<i class="fa fa-facebook"></i>', $model->facebook,['class'=>'rounded-x social_facebook','data-original-title'=>'Facebook'])?></li>
                </ul>             
            </h4>
        </div>
    </div>
</div>
