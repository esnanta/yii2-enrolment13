<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

$this->beginContent('@app/views/layouts/main.php'); 

use yii\helpers\Html;
use common\widgets\RecentBlogs as RecentBlogs;
use common\widgets\RecentComments as RecentComments;
?>

<!--=== Breadcrumbs ===-->
<div class="breadcrumbs">
    <div class="container">
        <h1 class="pull-left"><?= Html::a('Gsssaleri', ['album/index']); ?></h1>
        <h1 class="pull-right"><?= Yii::$app->formatter->format(time(), 'date'); ?></h1>
    </div>
</div><!--/breadcrumbs-->
<!--=== End Breadcrumbs ===-->

<div class="container content-md" style="padding-top:20px">
    <div class="row">
        <div class="col-md-9 md-margin-bottom-50">
            <?= $content; ?>
        </div>


        <div class="col-md-3">
            <!-- Blog Thumb v3 -->
            <div class="margin-bottom-50">

                <?= RecentBlogs::widget([
                    'title' => 'Recent Blog',
                    'maxData' => 10,
                ]) ?>                 

            </div>
            <!-- End Blog Thumb v3 -->


            <!-- Blog Thumb v2 -->
            <div class="margin-bottom-50">
                <?php RecentComments::widget([
                    'title' => 'Recent Comment',
                    'maxData' => 10,
                ]) ?>                  
            </div>
            <!-- End Blog Thumb v2 -->
        </div>           

    </div>
</div>





<?php $this->endContent(); ?>