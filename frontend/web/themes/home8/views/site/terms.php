<?php

/* @var $this yii\web\View */

use yii\helpers\Html;

?>


<div class="row-fluid privacy">
    <h4><?= $termAndCondition->title;?></h4>
    <?= $termAndCondition->content;?>
    
    <h4><?= $license->title;?></h4>
    <?= $license->content;?>

    <h4><?= $ownership->title;?></h4>
    <?= $ownership->content;?>  
    
    <h4><?= $usage->title;?></h4>
    <?= $usage->content;?>        
    
    <h4><?= $refunds->title;?></h4>
    <?= $refunds->content;?>       
</div>


