<?php

use yii\helpers\Html;
use yii\widgets\ListView;
use yii\data\ActiveDataProvider;

use backend\models\Blog;
use backend\models\Category;
use backend\models\Lookup;
/**
 * @var yii\web\View $this
 * @var backend\models\Staff $model
 */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Authors', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$categories = Category::find()->all();

/**
 * B L O G S
 */
$blogQuery = Blog::find()->where([
    'publish_status' => Lookup::getId(Yii::$app->params['LookupToken_Publish']),
    'author_id' => $model->id
]);

$blogProvider = new ActiveDataProvider([
    'query' => $blogQuery,
    'sort' => [
        'defaultOrder' => [
            'create_time' => SORT_DESC,
        ]
    ],
]);          
$blogProvider->pagination->pageSize=6;

?>

<?php
    $img = Html::img(str_replace('frontend', 'backend', $model->getImageUrl()), ['class'=>'img-responsive img-thumbnail','style'=>'width:250px;height:250px'],['alt' => 'alt image']);
?>


<div class="panel panel-default-dark">
    <div class="panel-heading">
        <h3 class="panel-title"><i class="fa fa-user"></i><?=$model->title;?>
        </h3>

    </div>
    
    <div class="panel-body">
        <div class="col-md-3">
            <?= $img; ?>
           
            <div class="shadow-wrapper margin-top-20">
                
                <ul class="social-icons social-icons-color">
                    
                    <?php
                        $model->instagram   = (empty($model->instagram)) ? NULL : $model->instagram;
                        $model->twitter     = (empty($model->twitter)) ? NULL : $model->twitter;
                        $model->google_plus = (empty($model->google_plus)) ? NULL : $model->google_plus;
                        $model->facebook    = (empty($model->facebook)) ? NULL : $model->facebook;
                    ?>                       
                    
                    <li><?= Html::a('<i class="fa fa-instagram"></i>', $model->instagram,['class'=>'rounded-x social_instagram','data-original-title'=>'Instagram'])?></li>    
                    <li><?= Html::a('<i class="fa fa-twitter"></i>', $model->twitter,['class'=>'rounded-x social_twitter','data-original-title'=>'Twitter'])?></li>        
                    <li><?= Html::a('<i class="fa fa-google-plus"></i>', $model->google_plus,['class'=>'rounded-x social_googleplus','data-original-title'=>'Google+'])?></li>       
                    <li><?= Html::a('<i class="fa fa-facebook"></i>', $model->facebook,['class'=>'rounded-x social_facebook','data-original-title'=>'Facebook'])?></li>
                </ul>                 
            </div>
            <div class="shadow-wrapper margin-top-20">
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
                            if($categoryModel->countAuthorBlog($model->id) > 0){
                        ?>

                                <tr>
                                    <td><?= ($i+1) ?></td>
                                    <td><?= $categoryModel->title ?></td>

                                    <td><span class="label label-success"><?= $categoryModel->countAuthorBlog($model->id); ?></span></td>
                                </tr>                    

                        <?php
                            }
                        }
                        ?>                    

                    </tbody>
                </table> 
            </div>

        </div>
        <div class="col-md-9">

            <blockquote class="hero box-shadow shadow-effect-2">
                <p>
                    <?=$model->description;?>
                </p>
            </blockquote>                  

            <hr>

            <?=
                ListView::widget([
                    'dataProvider' => $blogProvider,
                    'summary' => '',
            //        'options' => [
            //             //'tag' => 'div',
            //             'class' => 'masonry-box margin-bottom-50', //Masonry Box
            //             'id' => '',//list-wrapper
            //         ],        
            //        'itemOptions' => [
            //            //'tag' => 'li',
            //            'class' => 'blog-grid masonry-box-in col-2', //Blog Grid
            //
            //        ],      

                    'pager' => [
                        'firstPageLabel' => 'first',
                        'lastPageLabel' => 'last',
                        'prevPageLabel' => '<span class="glyphicon glyphicon-chevron-left"></span>',
                        'nextPageLabel' => '<span class="glyphicon glyphicon-chevron-right"></span>',
                        'maxButtonCount' => 3,
                        // Customzing options for pager container tag
                        'options' => [
                            //'tag' => 'div',
                            'class' => 'pager pager-v4 margin-bottom-50',
                            //'id' => 'pager-container',
                        ],

                        // Customzing CSS class for pager link
                        'linkOptions' => ['class' => 'rounded-3x'],
                        'activePageCssClass' => 'active',
                        'disabledPageCssClass' => 'disabled',

                        // Customzing CSS class for navigating link
                        'prevPageCssClass' => 'previous',
                        'nextPageCssClass' => 'next',
                        'firstPageCssClass' => 'first',
                        'lastPageCssClass' => 'last',
                    ],

                    'itemView' => '_blog_thumb',
                ]);
            ?>             

        </div>
    </div>
</div>
