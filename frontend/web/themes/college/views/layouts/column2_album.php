<?php
use yii\data\ActiveDataProvider;
use yii\helpers\Html;

use backend\models\Blog;
use backend\models\Event;
use backend\models\Lookup;
/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

$this->beginContent('@app/views/layouts/main.php'); 
?>

<div class="page-wrapper">
    <div class="page-content">
        <div class="row page-row">
            <div class="gallery-wrapper col-lg-8 col-md-7 col-12">
                <?= $content; ?>
            </div>
            
            <aside class="page-sidebar  col-lg-3 offset-lg-1 col-md-4 offset-md-1">                    
                <section class="widget has-divider">
                    <h3 class="title">Other News</h3>
                    
                    <?php                        
                        /**
                         * W A R T A  T E R B A R U
                         */
                        $sideNewsQuery = Blog::find()->limit(4)
                                ->where(['publish_status' => Lookup::getId(Yii::$app->params['LookupToken_Publish'])]);

                        $sideNewsProvider = new ActiveDataProvider([
                            'query' => $sideNewsQuery,
                            'pagination' => false,
                            'sort' => [
                                'defaultOrder' => [
                                    'create_time' => SORT_DESC,
                                ]
                            ],
                        ]);  

                        
                        foreach ($sideNewsProvider->getModels() as $blogModel) {
                    ?>
                    
                            <article class="news-item row">       
                                <figure class="thumb col-xl-2 col-3">
                                    
                                    <?php 
                                        $img = Html::img($blogModel->getCover($blogModel->content));
                                    ?>

                                    <?= Html::a(str_replace('frontend', 'backend', $img), $blogModel->getUrl()) ?>                                    
                                </figure>
                                <div class="details col-xl-10 col-9">
                                    <h4 class="title"><?= Html::a($blogModel->title, $blogModel->getUrl()) ?></h4>
                                </div>
                            </article><!--//news-item-->                    
                    
                    <?php
                        }
                    ?>                  

                </section><!--//widget-->
                <section class="widget has-divider">
                    <h3 class="title">Upcoming Events</h3>
                    
                    <?php
                    /**
                     * E V E N T
                     */
                    $eventQuery = Event::find()->limit(3);

                    $eventProvider = new ActiveDataProvider([
                        'query' => $eventQuery,
                        'pagination' => false,
                        'sort' => [
                            'defaultOrder' => [
                                'create_time' => SORT_DESC,
                            ]
                        ],
                    ]);
                    
                    
                    foreach ($eventProvider->getModels() as $evetModel) {
                    ?>  
                        
                        <article class="events-item row page-row">                                    
                            <div class="date-label-wrapper col-lg-3 col-4">
                                <p class="date-label">
                                    <span class="month"><?=date('M',$evetModel->date_start)?></span>
                                    <span class="date-number"><?=date('d',$evetModel->date_start)?></span>
                                </p>
                            </div><!--//date-label-wrapper-->
                            <div class="details col-lg-9 col-8">
                                <h5 class="title"><?= Html::a($evetModel->title, $evetModel->getUrl()) ?></h5>  
                                <p class="time text-muted">
                                    <?= Yii::$app->formatter->asDate($evetModel->date_start, 'php:d-m-y'); ?>
                                    -
                                    <?= Yii::$app->formatter->asDate($evetModel->date_end, 'php:d-m-y'); ?>
                                    <br>
                                    <?=$evetModel->location?>
                                </p>                  
                            </div><!--//details-->                                    
                        </article>     
                    
                    <?php    
                    }
                    ?>                     

                </section><!--//widget-->
            </aside>               

        </div>
    </div>
</div>





<?php $this->endContent(); ?>