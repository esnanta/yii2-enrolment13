<?php

use yii\helpers\Html;
use yii\widgets\ListView;
use yii\data\ActiveDataProvider;

use backend\models\Blog;
use backend\models\Category;
use backend\models\Lookup;
use backend\models\Ranking;
/**
 * @var yii\web\View $this
 * @var backend\models\Staff $model
 */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Authors', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$categories = Category::find()->all();
$rankings   = Ranking::find()->orderBy(['sequence'=>SORT_ASC])->all();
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
    $img = Html::img(str_replace('frontend', 'backend', $model->getImageUrl()), ['class'=>'img-responsive img-bordered full-width','style'=>'width:250px;height:250px'],['alt' => 'alt image']);
?>

<!-- About Me Block -->
<div class="container content-sm">
    <div class="row about-me">
        <div class="col-sm-3 shadow-wrapper md-margin-bottom-40">
            <div class="box-shadow shadow-effect-2">
                <?= $img;?>
            </div>
            <br>
            <dl>
                <dt>Deskripsi</dt>
                <dd><?=$model->description;?></dd>
            </dl>
            <br>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th style="width: 5%">#</th>
                        <th style="width: 45%">Posting</th>
                        <th style="width: 50%">Jumlah</th>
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

                                <td><?= $categoryModel->countAuthorBlog($model->id); ?></td>
                            </tr>                    

                    <?php
                        }
                    }
                    ?>                    
                </tbody>
            </table>             
            <br>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th style="width: 5%">#</th>
                        <th style="width: 45%">Title</th>
                        <th style="width: 50%">Deskripsi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    foreach ($rankings as $i=>$rankingModel) {

                    ?>
                        <tr>
                            <td><?= ($i+1) ?></td>
                            <td><?= $rankingModel->title ?></td>

                            <td><?= $rankingModel->description; ?></td>
                        </tr>  
                    <?php } ?>
                </tbody>
            </table>     
        </div>

        <div class="col-sm-9">
            <div class="overflow-h">
                <div class="pull-left">
                    <h2><?=$model->title;?></h2>
                    <span><?= $model->email;?></span>
                </div>
                
                <?php
                    $model->instagram   = (empty($model->instagram)) ? NULL : $model->instagram;
                    $model->twitter     = (empty($model->twitter)) ? NULL : $model->twitter;
                    $model->google_plus = (empty($model->google_plus)) ? NULL : $model->google_plus;
                    $model->facebook    = (empty($model->facebook)) ? NULL : $model->facebook;
                ?>                       

                <ul class="social-icons pull-right">
                    <li><?= Html::a('<i class="rounded-x social_instagram"></i>', $model->instagram,['class'=>'rounded-x social_instagram','data-original-title'=>'Instagram'])?></li>    
                    <li><?= Html::a('<i class="rounded-x social_twitter"></i>', $model->twitter,['class'=>'rounded-x social_twitter','data-original-title'=>'Twitter'])?></li>        
                    <li><?= Html::a('<i class="rounded-x social_googleplus"></i>', $model->google_plus,['class'=>'rounded-x social_googleplus','data-original-title'=>'Google+'])?></li>       
                    <li><?= Html::a('<i class="rounded-x social_facebook"></i>', $model->facebook,['class'=>'rounded-x social_facebook','data-original-title'=>'Facebook'])?></li>                
                </ul>
            </div>
            
            <br>
            
            <?=
                ListView::widget([
                    'dataProvider' => $blogProvider,
                    'summary' => '',
                    'options' => [
                         'tag' => 'div',
                         'class' => 'masonry-box', //Masonry Box

                     ],        
                    'itemOptions' => [
                        'tag' => 'div',
                        'class' => 'blog-grid masonry-box-in col-3', //Blog Grid
                    ],      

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

                    'itemView' => '_view_masonry',
                ]);
            ?>             
        </div>
    </div>

</div>
<!-- End About Me Block -->
