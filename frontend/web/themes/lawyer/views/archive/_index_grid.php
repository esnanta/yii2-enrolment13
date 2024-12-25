<?php

use yii\helpers\Html;

$unset = '#NA';
?>

<article class="u-shadow-v11">
    
    <?php
        if(!empty($model->file_name)){

            $assetUrl   = $model->getAssetUrl();
            $tmp        = explode('.', $model->asset);
            $ext        = end($tmp);

            if($ext=='jpg'||$ext=='jpeg'||$ext=='png'||$ext=='gif'){
                echo Html::img(str_replace('frontend', 'backend', $assetUrl), ['class' => 'img-fluid']);
    ?>

    <?php
            } else {
                echo \lesha724\documentviewer\ViewerJsDocumentViewer::widget([
                    'url'=> $assetUrl,//url на ваш документ
                    //'url'=> 'www.hubunganinternasional.id/main/admin/uploads/archive/sA9CMQGWN_JbpSHqt2lsIrMLkc9Cxfl6.docx',//url на ваш документ
                    'width'=>'100%',
                    'height'=>'300px',
                    //https://geektimes.ru/post/111647/
                ]);
            }
        }
    ?> 
    
    <div class="g-bg-white g-pa-30">
        <span class="d-block g-color-gray-dark-v4 g-font-weight-600 g-font-size-12 text-uppercase mb-2">
            <?=$model->archiveCategory->title;?> / <?= Yii::$app->formatter->format($model->created_at, 'date');?>
        </span>
        <h2 class="h5 g-color-black g-font-weight-600 mb-3">
            <?= Html::a($model->title, $model->getUrl(),(['class'=>'u-link-v5 g-color-black g-color-primary--hover g-cursor-pointer'])); ?>
     
        </h2>
        <p class="g-color-gray-dark-v4 g-line-height-1_8">
            <?= $model->description;?>
        </p>

        <hr class="g-my-20">

        <ul class="list-inline d-flex justify-content-between mb-0">
            <li class="list-inline-item g-color-gray-dark-v4">
                <i class="align-middle g-color-primary g-font-size-default mr-1 fa fa-user"></i>
                by <?= \common\models\User::getName($model->created_by);?>
            </li>
            <li class="list-inline-item g-color-gray-dark-v4">
                <?= Html::a('<i class="fa fa-download"></i> ('.$model->download_counter.') DOWNLOAD', ['archive/download','id'=>$model->id,'title'=>$model->title],['class'=>'d-inline-block g-color-gray-dark-v4 g-font-size-13 g-cursor-pointer g-text-underline--none--hover']); ?>
            </li>
        </ul>
    </div>
</article>