<?php
use yii\helpers\Html;
?>


<?php
    $sliderBlogs    = $dataProvider->getModels();  
    $limit          = 3; //4 recors karena dimulai dari 0
    $length         = count($sliderBlogs); 
    
    for($i=0;$i<$length;$i++){
        if($i==0){
            echo '<div class="item carousel-item active">';
                echo '<div class="row">';
        }
        else{
            echo '<div class="item carousel-item">';    
                echo '<div class="row">';
        }
                                    
        for ($j = $i; $j < $limit; $j++) {
?>
            <div class="col-lg-4 col-12 news-item">
                <h2 class="title" style="font-size:120%">
                    <?= Html::a($sliderBlogs[$j]->title, $sliderBlogs[$j]->getUrl()) ?>
                </h2>
                
                <?= 
                    Html::img($sliderBlogs[$j]->getCover($sliderBlogs[$j]->content), [
                        'class' => 'thumb',
                        'style'=>'width:110px;height:90px; padding-right:10px'
                    ])
                ?>

                <?=$sliderBlogs[$j]->readMore('100').'...';?>
                  
            </div><!--//news-item-->
<?php
            $i = $j;
        }
            $limit = $limit + $limit;
            echo '</div>';
        echo '</div>';
    }
?>
