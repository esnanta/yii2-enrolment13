<?php

/* @var $this yii\web\View */

use yii\helpers\Html;
use backend\models\Content;
use backend\models\Office;
?>

<?php
        $office             = Office::findOne(1);
        $termAndCondition   = Content::findOne(['token'=>'131']);
        $license            = Content::findOne(['token'=>'132']);
        $ownership          = Content::findOne(['token'=>'133']);
        $usage              = Content::findOne(['token'=>'134']);
        $refunds            = Content::findOne(['token'=>'135']);
?>




<div class="page-wrapper">    
    
    <div class="page-content">
        <div class="row page-row">
            <div class="privacy-wrapper col-lg-8 col-md-7 col-12">
                <div class="page-row">
                    
                    <header class="page-heading clearfix">
                        <h1 class="heading-title pull-left"><?= $termAndCondition->title;?></h1>
                    </header>                     
                    <?= $termAndCondition->content;?>
                    
                </div>
            </div>
            <aside class="page-sidebar  col-lg-3 offset-lg-1 col-md-4 offset-md-1">
                <section class="widget has-divider">
                    <h3 class="title"><?= $office->title;?></h3>
                    <p><?= $office->description;?></p>
                </section><!--//widget-->   

                <section class="widget has-divider">
                    <h3 class="title">Alamat</h3>
                    <p class="adr">
                        <span class="adr-group">       
                            <span class="street-address"><?= $office->address;?></span>
                        </span>
                    </p>
                </section><!--//widget-->     

                <section class="widget">
                    <h3 class="title">All Enquiries</h3>
                    <p class="tel"><i class="fa fa-phone"></i><?= $office->phone_number;?></p>
                    <p class="email"><i class="fa fa-envelope"></i><?= $office->email;?></p>
                </section>   
            </aside><!--//page-sidebar-->            
        </div>
    </div>
    
    
    
</div>
