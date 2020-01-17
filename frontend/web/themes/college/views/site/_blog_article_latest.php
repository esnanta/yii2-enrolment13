<?php
    use yii\helpers\Html;
?>

<?php
    $modelBlogs    = $dataProvider->getModels();  
    
    foreach ($modelBlogs as $model) {
?>
        <li class="media">
            <div class="media-left" style="padding-right:20px;padding-bottom:20px">
                
                <?php 
                    $img = Html::img($model->getCover($model->content), [
                        'class' => 'media-object img-thumbnail',
                        'style' => 'width:140px;height:100px'
                    ]);
                ?>
                
                <?= Html::a($img, $model->getUrl()) ?>
                
            </div>
            <div class="media-body">
                <h2 class="title" style="font-size:120%"><?= Html::a($model->title, $model->getUrl()) ?></h2>              
                <p class="by-author" style="margin-bottom: 5px">
                    <?= Yii::$app->formatter->format($model->create_time, 'date'); ?>
                </p>
                <p><?=$model->readMore('150').'...';?></p>
            </div>                                

        </li>
<?php
    }
?>



        
