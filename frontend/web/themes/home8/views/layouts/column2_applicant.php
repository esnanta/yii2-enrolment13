<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

$this->beginContent('@app/views/layouts/main.php'); 

use yii\helpers\Html;
use backend\models\Applicant;
use backend\models\Semester;
use backend\models\Document;
use backend\models\Lookup;

use common\widgets\Unify196RecentBlogs;

$url                    = Yii::$app->request->url;

$applicant              = Applicant::find()->where(['user_id'=>Yii::$app->user->identity->id])->one();
$semesters              = Semester::find()->all();
$documents              = Document::find()->all();

$cache                  = Yii::$app->cache;
$cacheModel             = Yii::$app->params['Cache_Model']; 
$cacheToken             = Yii::$app->params['Cache_Token'];

$lookupTokenYes         = $cache->getOrSet($cacheToken.Yii::$app->params['LookupToken_YES'], function () {
                                        return Lookup::getId(Yii::$app->params['LookupToken_YES']);
                        }); 

$familyTypeFather       = $cache->getOrSet($cacheModel.Yii::$app->params['LookupToken_FamilyFather'], function () { 
                                return Lookup::find()->where(['token'=>Yii::$app->params['LookupToken_FamilyFather']])->one();
                        });

$familyTypeMother       = $cache->getOrSet($cacheModel.Yii::$app->params['LookupToken_FamilyMother'], function () { 
                                return Lookup::find()->where(['token'=>Yii::$app->params['LookupToken_FamilyMother']])->one();
                        });

$familyTypeGuardian     = $cache->getOrSet($cacheModel.Yii::$app->params['LookupToken_FamilyGuardian'], function () { 
                                return Lookup::find()->where(['token'=>Yii::$app->params['LookupToken_FamilyGuardian']])->one();
                        });

$finalStatus    = $applicant->getFinalStatus();
$buttonIcon     = ($finalStatus == $lookupTokenYes) ? '<i class="fa fa-check"></i>' :'<i class="fa fa-exclamation-circle"></i>';
$buttonLabel    = ($finalStatus == $lookupTokenYes) ? 'primary' :'danger';                        
?>

<!--=== Breadcrumbs ===-->
<div class="breadcrumbs hidden-print">
    <div class="container">
        <h1 class="pull-left"><i class="fa fa-user"></i> <?= (empty($applicant->title)) ?  Yii::$app->user->identity->username : $applicant->title ?></h1>
        <h1 class="pull-right"><?= Yii::$app->formatter->format(time(), 'date'); ?></h1>
    </div>
</div><!--/breadcrumbs-->
<!--=== End Breadcrumbs ===-->

<div class="container content profile" style="padding-top:20px">
    <div class="row">

        <div class="col-md-3 md-margin-bottom-40 hidden-print">
            
                <?= Html::img(str_replace('frontend', 'backend', $applicant->getImageUrl()), ['class' => 'img-responsive img-thumbnail profile-img margin-bottom-10']); ?>
                <?= Html::a('<i class="fa fa-picture-o"></i> Change Picture', ['applicant/picture'], ['class' => 'btn-u btn-u-sm margin-bottom-10']);?>
                
                <ul class="list-group sidebar-nav-v1 margin-bottom-40" id="sidebar-nav-1">
                    <li class="list-group-item">
                        <?= Html::a('<i class="fa fa-bar-chart-o"></i> Summary <span class="pull pull-right label label-'.$buttonLabel.'">'.$buttonIcon.'</span>', ['applicant/summary','title'=>$applicant->title]);?>
                    </li>
                    <li class="list-group-item">
                        <?= Html::a('<i class="fa fa-user"></i> Biodata', ['applicant/profile','title'=>$applicant->title]);?>
                    </li>
                    <?php if(Yii::$app->params['Feat-Applicant-Academic']){?>
                        <li class="list-group-item">
                            <?= Html::a('<i class="fa fa-university"></i> Akademik', ['applicant/academic','title'=>$applicant->title]);?>
                        </li>
                    <?php } ?>
                    <?php if(Yii::$app->params['Feat-Applicant-Almamater']){?>
                        <li class="list-group-item">
                            <?= Html::a('<i class="fa fa-cubes"></i> Almamater', ['applicant/almamater','title'=>$applicant->title]);?>
                        </li>
                    <?php } ?>           
                        
                        
                    <?php if(Yii::$app->params['Feat-Applicant-Family']){?>
                        <?php
                        
                            $father     = (empty($familyTypeFather)) ? '-' : $familyTypeFather->title;
                            $mother     = (empty($familyTypeMother)) ? '-' : $familyTypeMother->title;
                            $guardian   = (empty($familyTypeGuardian)) ? '-' : $familyTypeGuardian->title;
                        
                            $isFamilyActive = '';
                            $collapseInFamily = '';
                            if (stripos($url, 'applicant/family?type='.Yii::$app->params['LookupToken_FamilyFather']) !== false ||
                                    stripos($url, 'applicant/family?type='.Yii::$app->params['LookupToken_FamilyMother']) !== false ||
                                    stripos($url, 'applicant/family?type='.Yii::$app->params['LookupToken_FamilyGuardian']) !== false) {
                                    $isFamilyActive='active';
                                    $collapseInFamily='in';
                            }                              
                        ?>
                        <li class="list-group-item list-toggle <?=$isFamilyActive;?>">
                            <a data-toggle="collapse" data-parent="#sidebar-nav-1" href="#collapse-family"><i class="fa fa-users"></i> Keluarga</a>
                            <ul id="collapse-family" class="collapse <?=$collapseInFamily;?>">
                                <li class="list-group-item"><?= Html::a('<i class="fa fa-angle-right "></i> Data '.$father, ['applicant/family','type'=>Yii::$app->params['LookupToken_FamilyFather'],'title'=>$applicant->title]);?></li>
                                <li class="list-group-item"><?= Html::a('<i class="fa fa-angle-right "></i> Data '.$mother, ['applicant/family','type'=>Yii::$app->params['LookupToken_FamilyMother'],'title'=>$applicant->title]);?></li>
                                <li class="list-group-item"><?= Html::a('<i class="fa fa-angle-right "></i> Data '.$guardian, ['applicant/family','type'=>Yii::$app->params['LookupToken_FamilyGuardian'],'title'=>$applicant->title]);?></li>
                            </ul>                        
                        </li>                       
                    <?php } ?>  
                        
                        
                    <?php if(Yii::$app->params['Feat-Applicant-Grade']){?>
                        
                        <?php
                            $isSemesterActive = '';
                            $collapseInSemester = '';
                            if (stripos($url, 'applicant/semester') !== false ||
                                    stripos($url, 'applicant/recapitulation') !== false ||
                                    stripos($url, 'applicant/update-grade') !== false) {
                                    $isSemesterActive='active';
                                    $collapseInSemester='in';
                            }                              
                        ?>
                        <li class="list-group-item list-toggle <?=$isSemesterActive;?>">
                            <a data-toggle="collapse" data-parent="#sidebar-nav-1" href="#collapse-semester"><i class="fa fa-book"></i> Raport</a>
                            <ul id="collapse-semester" class="collapse <?=$collapseInSemester;?>">
                                <?php foreach ($semesters as $i => $semesterModel) { ?>
                                    <li class="list-group-item"><?= Html::a('<i class="fa fa-angle-right "></i> Nilai '.$semesterModel->title, ['applicant/semester','id'=>$semesterModel->id,'title'=>$semesterModel->title]);?></li>
                                <?php
                                    }
                                ?>
                                <li class="list-group-item"><?= Html::a('<i class="fa fa-angle-right "></i> Rekapitulasi Nilai ', ['applicant/recapitulation','title'=>$semesterModel->title]);?></li>
                            </ul>                        
                        </li>                          
                        
                    <?php } ?>       
                        
                    <?php if(Yii::$app->params['Feat-Applicant-Document']){?>
                        
                        <?php
                            $isDocumentActive = '';
                            $collapseInDocument = '';
                            if (stripos($url, 'applicant/document') !== false) {
                                    $isDocumentActive='active';
                                    $collapseInDocument='in';
                            }                              
                        ?>
                        <li class="list-group-item list-toggle <?=$isDocumentActive;?>">
                            <a data-toggle="collapse" data-parent="#sidebar-nav-1" href="#collapse-document"><i class="fa fa-book"></i> Dokumen</a>
                            <ul id="collapse-document" class="collapse <?=$collapseInDocument;?>">
                                <?php foreach ($documents as $i => $documentModel) { ?>
                                    <li class="list-group-item"><?= Html::a('<i class="fa fa-angle-right "></i> ('.$documentModel->quantity.') '.$documentModel->title, ['applicant/document','id'=>$documentModel->id,'title'=>$documentModel->title]);?></li>
                                <?php
                                    }
                                ?>
                            </ul>                        
                        </li>                          
                        
                    <?php } ?>                         
                        
                </ul>
   
                <div class="panel-heading-v2 overflow-h">
                    <h2 class="heading-xs pull-left"><i class="fa fa-newspaper-o"></i> Informasi</h2>

                </div>            
            
                <!-- Latest Links -->
                <?= Unify196RecentBlogs::widget([
                    'title' => 'Recent Blog',
                    'maxData' => 5,
                ]) ?> 
                <!-- End Latest Links -->                
            
        </div>     
        
        <div class="col-md-9">
            <?= $content; ?>
        </div>


    </div>
</div>





<?php $this->endContent(); ?>

<script>
    var url = window.location;
    // Will only work if string in href matches with location
    $('li a[href="'+ url +'"]').parent().addClass('active');

    // Will also work for relative and absolute hrefs
    $('ul a').filter(function() {
        return this.href == url;
    }).parent().addClass('active');
</script>