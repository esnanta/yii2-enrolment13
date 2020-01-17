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

            <?php echo 
                Html::a(
                    '<div class="col-lg-4">'.
                        '<div class="card">'.
                            Html::img($sliderBlogs[$j]->getCover($sliderBlogs[$j]->content)).
                            '<h4>'.$sliderBlogs[$j]->title.'</h4>'.
                            '<p>'.$sliderBlogs[$j]->readMore("blue-button").'</p>'.
                        '</div>'.
                    '</div>', 
                    $sliderBlogs[$j]->getUrl()) 
            ?>

<?php
            $i = $j;
        }
            $limit = $limit + $limit;
            echo '</div>';
        echo '</div>';
    }
?>
