<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

$this->beginContent('@app/views/layouts/main.php'); 
use yii\helpers\Html;
?>

<!--=== Breadcrumbs ===-->
<div class="breadcrumbs">
    <div class="container">
        <h1 class="pull-left"><?= Html::a('Portfolio', ['portfolio/index']); ?></h1>
        <h1 class="pull-right"><?= Yii::$app->formatter->format(time(), 'date'); ?></h1>
    </div>
</div><!--/breadcrumbs-->
<!--=== End Breadcrumbs ===-->
                
<div class="container content-md" style="padding-top:20px">
    <div class="row blog-page blog-item">
        <div class="col-md-12">
            <?= $content; ?>       
        </div>
    </div>     
</div>
    


<?php $this->endContent(); ?>