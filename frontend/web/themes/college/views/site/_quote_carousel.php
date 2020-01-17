<?php
use yii\helpers\Html;
?>


<?php
    $models = $dataProvider->getModels();  
    foreach ($models as $i => $modelItem) {
        $isActive = ($i==0) ? 'active':'';
?>        
        <div class="carousel-item item <?=$isActive;?>">
            <blockquote class="quote">                                  
                <p><i class="fa fa-quote-left"></i><?=$modelItem->content;?></p>
            </blockquote>                
            <div class="source">
                <p class="people"><span class="name"><?=$modelItem->source;?></span><br /><span class="title"><?=$modelItem->title;?></span></p>
                <!--<img class="profile" src="assets/images/testimonials/profile-1.png"  alt="" />-->
            </div>                               
        </div><!--//item-->
<?php        
    }
?>


