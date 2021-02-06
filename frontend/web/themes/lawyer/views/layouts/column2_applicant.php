<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

$this->beginContent('@app/views/layouts/main.php'); 

use yii\helpers\Html;
use backend\models\Applicant;
use backend\models\ApplicantFamily;
use backend\models\Semester;
use backend\models\Document;

use common\widgets\BlogUnify263RecentBlogs;

$url                    = Yii::$app->request->url;

$applicant              = Applicant::find()->where(['user_id'=>Yii::$app->user->identity->id])->one();
$semesters              = Semester::find()->all();
$documents              = Document::find()->all();

$familyTypeFather       = ApplicantFamily::find()->where(['applicant_id'=>$applicant->id,'family_type'=>ApplicantFamily::FAMILY_TYPE_FATHER])->one();
$familyTypeMother       = ApplicantFamily::find()->where(['applicant_id'=>$applicant->id,'family_type'=>ApplicantFamily::FAMILY_TYPE_MOTHER])->one();
$familyTypeGuardian     = ApplicantFamily::find()->where(['applicant_id'=>$applicant->id,'family_type'=>ApplicantFamily::FAMILY_TYPE_GUARDIAN])->one();

$finalStatus    = $applicant->final_status;
$buttonIcon     = ($finalStatus == Applicant::FINAL_STATUS_YES) ? '<i class="fa fa-check"></i>' :'<i class="fa fa-exclamation-circle"></i>';
$buttonLabel    = ($finalStatus == Applicant::FINAL_STATUS_YES) ? 'primary' :'yellow';                        
?>



<section class="g-bg-secondary">

    <div class="container g-pt-50 g-pb-20 content profile">
        <div class="row justify-content-between">
            <div class="col-lg-3 g-mb-50 g-mb-0--lg hidden-print">
                <div class="u-block-hover g-pos-rel">
                    <figure>
                        <?= Html::img(str_replace('frontend', 'backend', $applicant->getImageUrl()), 
                                ['class' => 'img-fluid w-100 u-block-hover__main--zoom-v1']); ?>
                    </figure>
                    <!-- Figure Caption -->
                    <figcaption class="u-block-hover__additional--fade g-bg-black-opacity-0_5 ">
                        <div class="u-block-hover__additional--fade u-block-hover__additional--fade-up g-flex-middle">
                            <!-- Figure Social Icons -->
                            <ul class="list-inline text-center g-flex-middle-item--bottom g-mb-20">
                                <li class="list-inline-item align-middle g-mx-12--lg">
                                    <?= Html::a('<i class="fa fa-picture-o"></i> Foto (4x3)', ['applicant/picture'], 
                                            ['class' => 'u-icon-v1 u-icon-size--md g-color-white']);?>
                                </li>
                            </ul>
                            <!-- End Figure Social Icons -->
                        </div>
                    </figcaption>
                    <!-- End Figure Caption -->
                    <!-- User Info -->
                    <span class="g-pos-abs g-top-20 g-left-0">
                        <?php $applicantTitle = (!empty($applicant->title) ? $applicant->title:'Nama Anda') ;?>
                        <?= Html::a($applicantTitle, 
                                ['applicant/profile','title'=>$applicant->title],
                                ['class'=>'btn btn-sm u-btn-primary rounded-0']);?>
                        <small class="d-block g-bg-black g-color-white g-pa-5">
                            <?=Yii::$app->user->identity->username;?>
                        </small>
                    </span>
                    <!-- End User Info -->
                </div>

                <div class="list-group list-group-border-0 g-mb-40">   
                    <!-- SUMMARY -->
                    <?php 
                        $summaryTextLeft = '<span><i class="fa fa-bar-chart-o g-pos-rel g-top-1 g-mr-8"></i> Summary</span>';
                        $summaryTextRight = '<span class="pull pull-right u-label g-font-size-11 g-bg-'.$buttonLabel.' g-color-main g-rounded-20 g-px-10">'.$buttonIcon.'</span>';
                        $activeSummary = (stripos($url, 'summary')) ? 'active':'';
                        $activeBiodata = (stripos($url, 'profile')) ? 'active':'';
                        $activeAlmamater = (stripos($url, 'almamater')) ? 'active':'';
                    ?>
                    <?= Html::a($summaryTextLeft.$summaryTextRight, ['applicant/summary','title'=>$applicant->title],
                            ['class'=>'list-group-item justify-content-between '.$activeSummary]);?>
                    <!-- End SUMMARY -->  
                    
                    <!-- Profile -->
                    <?= Html::a('<i class="fa fa-user g-pos-rel g-top-1 g-mr-8"></i> Biodata', ['applicant/profile','title'=>$applicant->title],
                            ['class'=>'list-group-item list-group-item-action justify-content-between '.$activeBiodata]);?>
                    <!-- End Profile -->         
                     
                    <!-- Almamater -->
                    <?php if(Yii::$app->params['Feat-Applicant-Almamater']){?>
                        <?= Html::a('<i class="fa fa-cubes"></i> Asal Sekolah', ['applicant/almamater','title'=>$applicant->title],
                                ['class'=>'list-group-item list-group-item-action justify-content-between '.$activeAlmamater]);?>
                    <?php } ?>  
                    <!-- End Almamater --> 
                    
                    
                    <!-- FAMILY -->
                    <?php if(Yii::$app->params['Feat-Applicant-Family']){?>
                        <?php

                            $activeFather     = (stripos($url, 'applicant/family?type='.ApplicantFamily::FAMILY_TYPE_FATHER)) ? 'active':'';
                            $activeMother     = (stripos($url, 'applicant/family?type='.ApplicantFamily::FAMILY_TYPE_MOTHER)) ? 'active':'';
                            $activeGuardian   = (stripos($url, 'applicant/family?type='.ApplicantFamily::FAMILY_TYPE_GUARDIAN)) ? 'active':'';

                            $isFamilyActive = '';
                            $collapseInFamily = '';
                            if (stripos($url, 'applicant/family?type='.ApplicantFamily::FAMILY_TYPE_FATHER) !== false ||
                                    stripos($url, 'applicant/family?type='.ApplicantFamily::FAMILY_TYPE_MOTHER) !== false ||
                                    stripos($url, 'applicant/family?type='.ApplicantFamily::FAMILY_TYPE_GUARDIAN) !== false) {
                                    $isFamilyActive='active';
                                    $collapseInFamily='show';
                            }                              
                        ?>              
                        <div id="accordion">
                            <?= Html::a('<i class="fa fa-group"></i> Data orang Tua', [''],
                                        [
                                            'class'=>'list-group-item list-group-item-action justify-content-between ', 
                                            'data-toggle'=>'collapse',
                                            'data-target'=>'#collapseFamily'
                                        ]);
                            ?>
                            <div id="collapseFamily" class="collapse <?=$collapseInFamily;?>" aria-labelledby="headingOne" data-parent="#accordion">
                                <?= Html::a('<i class="fa fa-angle-right "></i> Data Ayah', 
                                        ['applicant/family','type'=>ApplicantFamily::FAMILY_TYPE_FATHER,'title'=>$applicant->title],
                                        ['class'=>'list-group-item list-group-item-action justify-content-between '.$activeFather,
                                            'style'=>'padding-left:40px']);?>
                                <?= Html::a('<i class="fa fa-angle-right "></i> Data Ibu', 
                                        ['applicant/family','type'=>ApplicantFamily::FAMILY_TYPE_MOTHER,'title'=>$applicant->title],
                                        ['class'=>'list-group-item list-group-item-action justify-content-between '.$activeMother,
                                            'style'=>'padding-left:40px']);?>
                                <?= Html::a('<i class="fa fa-angle-right "></i> Data Wali', 
                                        ['applicant/family','type'=>ApplicantFamily::FAMILY_TYPE_GUARDIAN,'title'=>$applicant->title],
                                        ['class'=>'list-group-item list-group-item-action justify-content-between '.$activeGuardian,
                                            'style'=>'padding-left:40px']);?>
                            </div> 
                        </div>
                    <?php } ?>  
                    <!-- END FAMILY -->

                    
                    <!-- NILAI -->
                    <?php if(Yii::$app->params['Feat-Applicant-Grade']){?>
                        <?php
                            $isSemesterActive = '';
                            $collapseInSemester = '';
                            if (stripos($url, 'applicant/semester') !== false ||
                                    stripos($url, 'applicant/recapitulation') !== false ||
                                    stripos($url, 'applicant/update-grade') !== false) {
                                    $isSemesterActive='active';
                                    $collapseInSemester='show';
                            }                              
                        ?>                    
                        <div id="accordion">
                            <?= Html::a('<i class="fa fa-graduation-cap"></i> Data Nilai', [''],
                                        [
                                            'class'=>'list-group-item list-group-item-action justify-content-between', 
                                            'data-toggle'=>'collapse',
                                            'data-target'=>'#collapseGrade'
                                        ]);
                            ?>

                            <div id="collapseGrade" class="collapse <?=$collapseInSemester;?>" aria-labelledby="headingTwo" data-parent="#accordion">
                                <?php foreach ($semesters as $i => $semesterModel) { 
                                    $newTitle       = str_replace(' ', '+', $semesterModel->title);
                                    $activeSemester = (stripos($url, $newTitle)) ? 'active':'';
                                ?>
                                    <?= Html::a('<i class="fa fa-angle-right "></i> Nilai '.$semesterModel->title, 
                                            ['applicant/semester','id'=>$semesterModel->id,'title'=>$semesterModel->title],
                                            ['class'=>'list-group-item list-group-item-action justify-content-between '.$activeSemester,
                                                'style'=>'padding-left:40px']);?>
                                <?php
                                    }
                                ?>                    
                                <?= Html::a('<i class="fa fa-angle-right "></i> Rekapitulasi Nilai ', 
                                        ['applicant/recapitulation','title'=>$semesterModel->title],
                                        ['class'=>'list-group-item list-group-item-action justify-content-between',
                                            'style'=>'padding-left:40px']);?>
                            </div>
                        </div>
                            
                    
                    

                    <?php } ?>
                    <!-- END NILAI -->                    
                    
                    <!-- DOKUMEN -->
                    <?php if(Yii::$app->params['Feat-Applicant-Document']){?>
                        <?php
                            $isDocumentActive = '';
                            $collapseInDocument = '';
                            if (stripos($url, 'applicant/document') !== false) {
                                    $isDocumentActive='active';
                                    $collapseInDocument='show';
                            }                              
                        ?>
                        <div id="accordion">
                                <?= Html::a('<i class="fa fa-cubes"></i> Data Dokumen', [''],
                                        [
                                            'class'=>'list-group-item list-group-item-action justify-content-between ', 
                                            'data-toggle'=>'collapse',
                                            'data-target'=>'#collapseDocument'
                                        ]);
                            ?>

                            <div id="collapseDocument" class="collapse <?=$collapseInDocument;?>" aria-labelledby="headingTwo" data-parent="#accordion">
                                <?php 
                                    foreach ($documents as $i => $documentModel) { 
                                        $newTitle       = str_replace(' ', '+', $documentModel->title);
                                        $activeDocument = (stripos($url, $newTitle)) ? 'active':'';                                    
                                ?>
                                    <?= Html::a('<i class="fa fa-angle-right "></i> ('.$documentModel->quantity.') '.$documentModel->title, 
                                            ['applicant/document','id'=>$documentModel->id,'title'=>$documentModel->title],
                                            ['class'=>'list-group-item list-group-item-action justify-content-between '.$activeDocument]);?>
                                <?php
                                    }
                                ?>
                            </div>
                        </div>
                            

                    <?php } ?>
                    <!-- END DOKUMEN -->                    

                </div>
                
                <div class="panel-heading-v2 overflow-h">
                    <h2 class="heading-xs pull-left"><i class="fa fa-newspaper-o"></i> Informasi</h2>

                </div> 
                
                <div class="g-mb-50">
                    <h3 class="h5 g-color-black g-font-weight-600 mb-4">Publications</h3>

                    <?=
                    BlogUnify263RecentBlogs::widget([
                        'title' => 'Recent Blog',
                        'maxData' => 5,
                    ]) 
                    ?>                                  

                </div>              

            </div>     

            <div class="col-lg-9 g-mb-80">
                <?= $content; ?>
            </div>


        </div>
    </div>

</section>



<?php $this->endContent(); ?>

<!--<script>
    var url = window.location;
    // Will only work if string in href matches with location
    $('list-group a[href="'+ url +'"]').parent().addClass('active');

    // Will also work for relative and absolute hrefs
    $('div a').filter(function() {
        return this.href == url;
    }).parent().addClass('active');
</script>-->