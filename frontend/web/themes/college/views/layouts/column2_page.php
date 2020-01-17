<?php
use yii\data\ActiveDataProvider;
use yii\helpers\Html;

use backend\models\Blog;
use backend\models\Event;
use backend\models\Lookup;
use backend\models\Office;
/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

$this->beginContent('@app/views/layouts/main.php'); 

$office         = Office::findOne(1);
?>

<div class="page-wrapper">
    <div class="page-content">
        <div class="row page-row">
            <div class="privacy-wrapper col-lg-8 col-md-7 col-12">
                <?= $content; ?>
            </div>
            
            <aside class="page-sidebar  col-lg-3 offset-lg-1 col-md-4 offset-md-1">      
                <section class="widget">
                    <h3 class="title">Contact</h3>
                    <p><?= $office->description;?></p>
                    <p class="tel"><i class="fa fa-phone"></i>Tel: <?= $office->phone_number;?></p>
                    <p class="email"><i class="fa fa-envelope"></i>Email: <?= $office->email;?></p>
                </section><!--//widget-->                                          
            </aside>            
            
            
        </div>
    </div>
</div>





<?php $this->endContent(); ?>