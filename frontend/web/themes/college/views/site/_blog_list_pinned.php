<?php
    use yii\helpers\Html;
?>

<?php
    $modelBlogs    = $dataProvider->getModels();  
    
    foreach ($modelBlogs as $blog) {
?>
        <hr>
        <h2 class="title" style="font-size: 120%"><?= Html::a($blog->title, $blog->getUrl()) ?></h2>   
        
        <p class="by-author" style="margin-bottom: 5px">
            <?= Yii::$app->formatter->format($blog->create_time, 'date'); ?>
        </p>
                       
<?php
    }
?>



        
