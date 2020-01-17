<?php
use yii\helpers\Html;
use yii\widgets\ListView;
use yii\data\ActiveDataProvider;
use backend\models\Blog;
use backend\models\Category;
use backend\models\Lookup;

use common\widgets\Blog19TagCloud1;

/* @var $this yii\web\View */

$this->title = Yii::$app->name;

/**
 * /////////////////////////////////////////////////////////////////////////////
 * C A T E G O R Y
 * /////////////////////////////////////////////////////////////////////////////
 */


$categories = Category::find()->limit(5)
        ->where(['<>','sequence','1'])
        ->orderBy(['sequence'=>SORT_ASC,'title' => SORT_ASC])->all();

/**
 * -----------------------------------------------------------------------------
 * E N D   C A T E G O R Y
 * -----------------------------------------------------------------------------
 */


/**
 * /////////////////////////////////////////////////////////////////////////////
 * S L I D E R
 * /////////////////////////////////////////////////////////////////////////////
 */
$sliderQuery = Blog::find()->limit(6)->where(['publish_status' => Lookup::getId(Yii::$app->params['LookupToken_Publish'])]);

$sliderProvider = new ActiveDataProvider([
    'query' => $sliderQuery,
    'pagination' => false,
    'sort' => [
        'defaultOrder' => [
            'create_time' => SORT_DESC,
        ]
    ],
]);

$sliderBlogs = $sliderProvider->getModels();

/**
 * -----------------------------------------------------------------------------
 * E N D S L I D E R
 * -----------------------------------------------------------------------------
 */


/**
 * /////////////////////////////////////////////////////////////////////////////
 * MAIN BLOG & RIGHT BLOGS
 * /////////////////////////////////////////////////////////////////////////////
 */

$singleMainBlogQuery = Blog::find()->limit(1)->where([
    'publish_status' => Lookup::getId(Yii::$app->params['LookupToken_Publish'])
    //'tx_category.sequence'=>'1',
])->joinWith('category');

$singleMainBlogProvider = new ActiveDataProvider([
    'query' => $singleMainBlogQuery,
    'pagination' => false,
    'sort' => [
        'defaultOrder' => [
            'create_time' => SORT_DESC,
        ]
    ],
]);

$rightMainBlogQuery = Blog::find()->limit(5)
        ->where(['publish_status' => Lookup::getId(Yii::$app->params['LookupToken_Publish'])])
        ->andWhere(['<>','tx_category.sequence','1'])
        ->joinWith('category');

$rightMainBlogProvider = new ActiveDataProvider([
    'query' => $rightMainBlogQuery,
    'pagination' => false,
    'sort' => [
        'defaultOrder' => [
            'create_time' => SORT_DESC,
        ]
    ],
]);

/**
 * -----------------------------------------------------------------------------
 * END MAIN BLOG & RIGHT BLOGS
 * -----------------------------------------------------------------------------
 */

/**
 * /////////////////////////////////////////////////////////////////////////////
 * PINNED BLOG
 * /////////////////////////////////////////////////////////////////////////////
 */
$pinnedBlogQuery = Blog::find()->limit(5)->where([
    'publish_status' => Lookup::getId(Yii::$app->params['LookupToken_Publish']),
    'pinned_status' => Lookup::getId(Yii::$app->params['LookupToken_YES']),
]);

$pinnedBlogProvider = new ActiveDataProvider([
    'query' => $pinnedBlogQuery,
    'pagination' => false,
    'sort' => [
        'defaultOrder' => [
            'create_time' => SORT_DESC,
        ]
    ],
]);

/**
 * -----------------------------------------------------------------------------
 * END PINNED BLOG
 * -----------------------------------------------------------------------------
 */

/**
 * /////////////////////////////////////////////////////////////////////////////
 * WEEKLY BLOG
 * /////////////////////////////////////////////////////////////////////////////
 */
$weeklyBlogQuery = Blog::find()->limit(4)->where([
    'publish_status' => Lookup::getId(Yii::$app->params['LookupToken_Publish'])
]);

$weeklyBlogProvider = new ActiveDataProvider([
    'query' => $weeklyBlogQuery,
    'pagination' => false,
    'sort' => [
        'defaultOrder' => [
            'create_time' => SORT_DESC,
        ]
    ],
]);


/**
 * -----------------------------------------------------------------------------
 * END WEEKLY BLOG
 * -----------------------------------------------------------------------------
 */


/**
 * /////////////////////////////////////////////////////////////////////////////
 * POPULAR BLOG
 * TIGA BERITA DI TENGAH
 * /////////////////////////////////////////////////////////////////////////////
 */
$popularBlogQuery = Blog::find()->limit(3)
        ->where(['publish_status' => Lookup::getId(Yii::$app->params['LookupToken_Publish'])])
        ->andWhere(['>','view_counter','20']);

$popularBlogProvider = new ActiveDataProvider([
    'query' => $popularBlogQuery,
    'pagination' => false,
    'sort' => [
        'defaultOrder' => [
            'create_time' => SORT_DESC,
        ]
    ],
]);

/**
 * -----------------------------------------------------------------------------
 * END POPULAR BLOG
 * -----------------------------------------------------------------------------
 */


/**
 * /////////////////////////////////////////////////////////////////////////////
 * FEATURE BLOG
 * /////////////////////////////////////////////////////////////////////////////
 */
$featureBlogQuery = Blog::find()->limit(5)
        ->where(['publish_status' => Lookup::getId(Yii::$app->params['LookupToken_Publish'])]);

$featureBlogProvider = new ActiveDataProvider([
    'query' => $featureBlogQuery,
    'pagination' => false,
    'sort' => [
        'defaultOrder' => [
            'create_time' => SORT_DESC,
        ]
    ],
]);

/**
 * -----------------------------------------------------------------------------
 * END FEATURE BLOG
 * -----------------------------------------------------------------------------
 */

/**
 * /////////////////////////////////////////////////////////////////////////////
 * LATEST MULTIPLE BLOG
 * /////////////////////////////////////////////////////////////////////////////
 */
$otherMultipleBlogQuery = Blog::find()->limit(6)
        ->where(['publish_status' => Lookup::getId(Yii::$app->params['LookupToken_Publish'])])
        ->andWhere(['<','create_time',strtotime("-45 days", time())])
        ->orderBy(['rand()' => SORT_DESC]);

$otherMultipleBlogProvider = new ActiveDataProvider([
    'query' => $otherMultipleBlogQuery,
    'pagination' => false,
    'sort' => [
        'defaultOrder' => [
            'create_time' => SORT_DESC,
        ]
    ],
]);

/**
 * -----------------------------------------------------------------------------
 * END LATEST MULTIPLE BLOG
 * -----------------------------------------------------------------------------
 */

?>

<!-- Master Slider -->
<div class="row">
    <div class="col-md-12">
        <!-- Master Slider -->
        <div class="master-slider ms-skin-black-2 round-skin" id="masterslider">

            <?php

                foreach ($sliderBlogs as $i => $sliderBlogItemData) {
                    $active = '';
                    if ($i == 0) {
                        $active = 'active';
                    }

                    $src = str_replace('frontend', 'backend', $sliderBlogItemData->getCover($sliderBlogItemData->content));
            ?>
                    <div class="ms-slide blog-slider">
                        <img src=<?php echo $src; ?> data-src="<?php echo $src; ?>" alt=""/>
                        <span class="blog-slider-badge"><?php echo $sliderBlogItemData->category->title; ?></span>
                        <div class="ms-info"></div>
                        <div class="blog-slider-title" style="background: rgba(0, 0, 0, 0.8);bottom: 0px;">
                            <span class="blog-slider-posted">
                                <?= Yii::$app->formatter->format($sliderBlogItemData->create_time, 'date'); ?>
                            </span>
                            <h2>
                                <?= Html::a($sliderBlogItemData->title, $sliderBlogItemData->getUrl(), ['class' => '']) ?>
                            </h2>
                        </div>
                        <div class="ms-thumb">
                            <h3><?php echo $sliderBlogItemData->category->title; ?></h3>
                            <p><?php echo $sliderBlogItemData->title; ?></p>
                        </div>
                    </div>
            <?php
                }
            ?>

        </div>
        <!-- End Master Slider -->
    </div>
</div>
<!-- Master Slider -->



<hr>

<div class="row">


    <div class="col-md-9">

        <!-- Tab v4 -->
        <div class="tab-v4 margin-bottom-20">
            <!-- Tab Heading -->
            <div class="tab-heading">
                <h2><i class="fa fa-newspaper-o"></i> Rubrik</h2>
                <ul class="nav nav-tabs" role="tablist">
                    <li class="home active">
                        <a href="#tab-v4-all" role="tab" data-toggle="tab">All</a>
                    </li>

                    <?php
                        foreach ($categories as $i => $categoryModel) {
                    ?>
                        <li>
                            <a href="#tab-v4-<?php echo str_replace(' ', '', $categoryModel->title);?>" role="tab" data-toggle="tab"><?php echo $categoryModel->title;?></a>
                        </li>
                    <?php
                        }
                    ?>

                </ul>
            </div>
            <!-- End Latest News -->

            <!-- Tab Content -->
            <div class="tab-content">
                <div class="tab-pane fade in active" id="tab-v4-all">
                    <div class="row">
                        <div class="col-sm-7">
                            <!-- Blog Grid -->

                            <?=
                                ListView::widget([
                                    'dataProvider' => $singleMainBlogProvider,
                                    'summary'=>'',
                                    'itemView' => '_blog_grid_single',
                                ]);
                            ?>

                            <!-- End Blog Grid -->
                        </div>

                        <div class="col-sm-5">
                            <!-- Blog Thumb -->
                            <?=
                                ListView::widget([
                                    'dataProvider' => $rightMainBlogProvider,
                                    'summary'=>'',
                                    'itemView' => '_blog_thumb',
                                ]);
                            ?>
                            <!-- End Blog Thumb -->

                        </div>
                    </div><!--/end row-->
                </div>

                <?php

                ////////////////////////////////////////////////////////////////
                ////////////////////////////////////////////////////////////////
                ////////////////////////////////////////////////////////////////

                    foreach ($categories as $categoryModel) {

                        $categorySingleNewsCriteria = Blog::find()->limit(1)->where(['publish_status' => Lookup::getId(Yii::$app->params['LookupToken_Publish'])]);

                        $categorySingleNewsProvider = new ActiveDataProvider([
                            'query' => $categorySingleNewsCriteria,
                            'pagination' => false,
                            'sort' => [
                                'defaultOrder' => [
                                    'create_time' => SORT_DESC,
                                ]
                            ],
                        ]);

                        $categoryMultipleNewsCriteria = Blog::find()->limit(5)->where([
                            'publish_status' => Lookup::getId(Yii::$app->params['LookupToken_Publish']),
                            'category_id' => $categoryModel->id
                        ]);

                        $categoryMultipleNewsProvider = new ActiveDataProvider([
                            'query' => $categoryMultipleNewsCriteria,
                            'pagination' => false,
                            'sort' => [
                                'defaultOrder' => [
                                    'create_time' => SORT_DESC,
                                ]
                            ],
                        ]);

                ?>

                    <div class="tab-pane fade" id="tab-v4-<?php echo str_replace(' ', '', $categoryModel->title) ;?>">
                        <div class="row">
                            <div class="col-sm-7">
                                <!-- Blog Grid -->
                                <?=
                                    ListView::widget([
                                        'dataProvider' => $categorySingleNewsProvider,
                                        'summary'=>'',
                                        'itemView' => '_blog_grid_single',
                                    ]);
                                ?>
                                <!-- End Blog Grid -->
                            </div>

                            <div class="col-sm-5">
                                <!-- Blog Thumb -->
                                <?=
                                    ListView::widget([
                                        'dataProvider' => $categoryMultipleNewsProvider,
                                        'summary'=>'',
                                        'itemView' => '_blog_thumb',
                                    ]);
                                ?>
                                <!-- End Blog Thumb -->
                            </div>
                        </div><!--/end row-->
                    </div>
                <?php
                    }
                ////////////////////////////////////////////////////////////////
                ////////////////////////////////////////////////////////////////
                ////////////////////////////////////////////////////////////////
                ?>


            </div>
            <!-- End Tab Content -->
        </div>
        <!-- End Tab v4 -->


        <!-- Blog Thumb v4 -->
        <div class="margin-bottom-20">
            <h2 class="title-v4"><i class="fa fa-clock-o"></i> Weekly News</h2>
            <div class="row margin-bottom-20">

                <?=
                    ListView::widget([
                        'dataProvider' => $weeklyBlogProvider,
                        'summary'=>'',
                        'itemView' => '_blog_thumb_v4',
                    ]);
                ?>

            </div>
        </div>
        <!-- End Blog Thumb v4 -->


    </div>

    <div class="col-md-3">
        <!-- Blog Thumb v3 -->
        <div class="margin-bottom-20">
            <h2 class="title-v4"><i class="fa fa-thumb-tack"></i> Pinned</h2>
                <?=
                    ListView::widget([
                        'dataProvider' => $pinnedBlogProvider,
                        'summary'=>'',
                        'itemView' => '_blog_thumb_v3',
                    ]);
                ?>

        </div>

        <div class="margin-bottom-20">
            <h2 class="title-v4"><i class="fa fa-tags"></i> Tags</h2>
                <?= Blog19TagCloud1::widget([
                    'title' => 'Tags',
                    'maxTags' => 5,
                ]) ?>
        </div>
        <!-- End Blog Thumb v3 -->

    </div>

</div>

<!-- POPULAR -->
<div class="row">
    <div class="col-sm-12">
        <h2 class="title-v4"><i class="fa fa-line-chart"></i> Popular</h2>
    </div>

    <?=
        ListView::widget([
            'dataProvider' => $popularBlogProvider,
            'summary'=>'',
            'itemView' => '_blog_grid_multiple',
        ]);
    ?>
</div>
<!-- END POPULAR -->

<hr>

<div class="row">

    <div class="col-md-9 md-margin-bottom-20">
        <h2 class="title-v4"><i class="fa fa-line-chart"></i> Feature</h2>
        <?=
            ListView::widget([
                'dataProvider' => $featureBlogProvider,
                'summary'=>'',
                'itemView' => '_blog_grid_feature',
            ]);
        ?>
    </div>

    <div class="col-md-3 md-margin-bottom-20">
        <h2 class="title-v4"><i class="fa fa-folder"></i> Lainnya</h2>
            <?=
                ListView::widget([
                    'dataProvider' => $otherMultipleBlogProvider,
                    'summary'=>'',
                    'itemView' => '_blog_thumb_v3',
                ]);
            ?>
    </div>
</div>