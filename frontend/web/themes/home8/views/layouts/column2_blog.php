<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

$this->beginContent('@app/views/layouts/main.php'); 
use yii\helpers\Html;
use common\widgets\Unify196RecentBlogs;
use common\widgets\Unify196TagCloud;
use common\widgets\Unify196PhotoStream;
?>

<!--=== Breadcrumbs ===-->
<div class="breadcrumbs">
    <div class="container">
        <h1 class="pull-left">Informasi<?php //Html::a('Warta', ['blog/index']); ?></h1>
        <h1 class="pull-right"><?= Yii::$app->formatter->format(time(), 'date'); ?></h1>
    </div>
</div><!--/breadcrumbs-->
<!--=== End Breadcrumbs ===-->
                
<div class="container content-md" style="padding-top:20px">
    <div class="row blog-page blog-item">
        <div class="col-md-9">
            <?= $content; ?>       
        </div>
        <div class="col-md-3">

            <div class="headline-v2 bg-color-light"><h2>Blog Terbaru</h2></div>
            <!-- Latest Links -->
            <?= Unify196RecentBlogs::widget([
                'title' => 'Recent Blog',
                'maxData' => 5,
            ]) ?> 
            <!-- End Latest Links -->       

            <div class="headline-v2 bg-color-light"><h2>Tags</h2></div>
            <?= Unify196TagCloud::widget([
                'title' => 'Tags',
                'maxTags' => 5,
            ]) ?>      
            
            <!--<div class="headline-v2 bg-color-light"><h2>Photo</h2></div>-->
            <?php 
//                Unify196PhotoStream::widget([
//                    'title' => 'Photo',
//                    'maxData' => 9,
//                ]) 
            ?>                
        </div>
    </div>     
</div>
    


<?php $this->endContent(); ?>