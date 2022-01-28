<?php
use common\widgets\lawyer\RecentBlogs;
use common\widgets\lawyer\LinkCloud;
use common\widgets\lawyer\TagCloud;

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

$this->beginContent('@app/views/layouts/main.php'); 
?>
<?php
//    Breadcrumbs::widget([
//        'indexTitle' => Html::a('Index', ['blog/index'], ['class' => 'u-link-v5 g-color-main g-color-primary--hover']),
//        'pageTitle' => 'Blog',
//    ]); 
?> 
<section class="g-bg-secondary">
    <div class="container g-pt-50 g-pb-20">
        <div class="row justify-content-between">
            <div class="col-lg-9 g-mb-80">
                <div class="g-pr-20--lg">
                    <?=$this->render('flash_message')?> 
                    <?= $content; ?>
                </div>
            </div>
            <div class="col-lg-3 g-brd-left--lg g-brd-gray-light-v4 g-mb-80">
                <div class="g-pl-20--lg">
                    
                    <!-- Publications -->
                    <div class="g-mb-50">
                        <h3 class="h5 g-color-black g-font-weight-600 mb-4">Pinned</h3>

                        <?=
                        RecentBlogs::widget([
                            'title' => 'Recent Blog',
                            'maxData' => 5,
                        ]) 
                        ?>                                  

                    </div>
                    <!-- End Publications -->
                    
                    <hr class="g-brd-gray-light-v4 g-mt-50 mb-0">
                    
                    <!-- Publications -->
                    <div class="g-mb-50">
                        <h3 class="h5 g-color-black g-font-weight-600 mb-4">Site Links</h3>

                        <?=
                            LinkCloud::widget([
                            'title' => 'All Links',
                            'maxData' => 5,
                        ]) 
                        ?>                                  

                    </div>
                    <!-- End Publications -->
                    
                    <hr class="g-brd-gray-light-v4 g-mt-50 mb-0">
                    
                    <div id="stickyblock-start">
                        <div class="js-sticky-block g-sticky-block--lg g-pt-50" data-responsive="true" data-start-point="#stickyblock-start" data-end-point="#stickyblock-end">
                            <!-- Tags -->
                            <div class="g-mb-50">
                                <h3 class="h5 g-color-black g-font-weight-600 mb-4">Tags</h3>
                                <ul class="list-unstyled g-font-size-13 mb-0">
                                    <?=
                                    TagCloud::widget([
                                        'title' => 'Tags',
                                        'maxTags' => 5,
                                    ]) 
                                            ?>   
                                </ul>
                            </div>
                            <!-- End Tags -->
                        </div>
                    </div>

                </div>
            </div>        
        </div>
    </div>
</section>

<?php $this->endContent(); ?>