<?php

use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\Staff $model
 */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Authors', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<?php
    $img = Html::img(str_replace('frontend', 'backend', $model->getImageUrl()), ['class'=>'img-fluid'],['alt' => 'alt image']);
?>

<div class="page-wrapper">
    <div class="page-content">
        <div class="row page-row" >
            <figure class="thumb col-lg-3 col-4">
                <?= $img; ?>
            </figure>
            <div class="details col-lg-9 col-8">
                <h3 class="title"><?=$model->title;?></h3>

                <blockquote class="quote">
                    <?=$model->description;?>
                </blockquote>                
                
                                              
            </div>     
            
            
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Posting</th>
                        <th>Jumlah</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($categories as $i=>$categoryModel) {
                    ?>
                    
                        <tr>
                            <td><?= ($i+1) ?></td>
                            <td><?= $categoryModel->title ?></td>
 
                            <td><span class="label label-success"><?= $categoryModel->countAuthorBlog($model->id); ?></span></td>
                        </tr>                    
                    
                    <?php
                        
                    }
                    ?>                    
                    
                </tbody>
            </table>            
            
        </div>
    </div>
</div>

        

