<?php

use yii\helpers\Html;

use backend\models\Applicant;
use backend\models\ApplicantFamily;
use backend\models\EducationalStage;

/**
 * @var yii\web\View $this
 * @var backend\models\Applicant $applicant
 */

$this->title = $applicant->title;
//$this->params['breadcrumbs'][] = ['label' => 'Applicants', 'url' => ['index']];
//$this->params['breadcrumbs'][] = $this->title;

$dateToday          = time();
$dateDue            = $event->date_end;

$finalStatus        = $applicant->final_status;
$buttonText         = ($finalStatus == Applicant::FINAL_STATUS_YES) ? 'Finalisasi pada '.Yii::$app->formatter->format($applicant->date_final, 'datetime') : 'Finalisasi';
$buttonIcon         = ($finalStatus == Applicant::FINAL_STATUS_YES) ? '<i class="fa fa-check"></i>' :'<i class="fa fa-exclamation-circle"></i>';
$buttonLabel        = ($finalStatus == Applicant::FINAL_STATUS_YES) ? 'primary' :'danger';
$finalTitle         = ($finalStatus == Applicant::FINAL_STATUS_YES) ? 'Finalisasi pada '.Yii::$app->formatter->format($applicant->date_final, 'datetime') : 'Belum Finalisasi';


?>


<!-- Info Panel -->
<div class="panel panel-info">
    <div class="panel-heading">
        <h3 class="panel-title"><i class="fa fa-tasks"></i> Summary <span class="pull pull-right"><?=$buttonText;?></span></h3>
    </div>
    <div class="panel-body">        
       
        <div class="tag-box tag-box-v2" style="margin-bottom:0px; padding:10px">
            <ol>
                <li style="padding-bottom:5px">Diharapkan setiap peserta mengisi data sehingga progress indikator mencapai sempurna.</li>
                <li style="padding-bottom:5px">Klik tombol <span class="u-label g-bg-primary g-rounded-3 g-mr-10">Finalisasi</span> setelah menyelesaikan seluruh proses pengisian data.</li>
                <li style="padding-bottom:5px">Tombol <span class="u-label g-bg-green g-rounded-3 g-mr-10">Print</span> bisa diakses setelah finalisasi data.</li>
<!--                <li style="padding-bottom:5px">Web Admin : <strong>Syahrul Hamdi, S.Pd (085 358 836836)</strong> - <strong>Nanta Es (081 804 292926)</strong></li>-->
                <li style="padding-bottom:5px">Web Admin : Nanta Es (081 804 292926)</strong></li>
            </ol>

        </div>
                
        
        <br>
        
        <div class="card border-0 rounded-0 g-mb-10">
            <!-- Panel Header -->
            <div class="card-header d-flex align-items-center justify-content-between g-bg-primary border-0 g-mb-15">
                <h3 class="h6 mb-0">
                    <span style="color:white">
                        <i class="icon-layers g-pos-rel g-top-1 g-mr-5"></i> Indikator Pengisian Data
                    </span>
                </h3>
            </div>
            <!-- End Panel Header -->

            <!-- Panel Body -->
            <div class="js-scrollbar card-block u-info-v1-1 g-bg-white-gradient-v1--after g-height-600 g-pa-0">

                <?php 
                    if(Yii::$app->params['Feat-Applicant']){

                        $fieldFilledApplicant    = 0;              
                        $totalFieldApplicant     = 22;

                        /*01*/(!empty($applicant->family_card_number)) ? ($fieldFilledApplicant+=1) : ($fieldFilledApplicant+0);
                        /*02*/(!empty($applicant->identity_number)) ? ($fieldFilledApplicant+=1) : ($fieldFilledApplicant+0);
                        /*03*/(!empty($applicant->birth_certificate_number)) ? ($fieldFilledApplicant+=1) : ($fieldFilledApplicant+0);
                        /*04*/(!empty($applicant->title)) ? ($fieldFilledApplicant+=1) : ($fieldFilledApplicant+0);
                        /*05*/(!empty($applicant->gender_status)) ? ($fieldFilledApplicant+=1) : ($fieldFilledApplicant+0);
                        /*06*/(!empty($applicant->birth_place)) ? ($fieldFilledApplicant+=1) : ($fieldFilledApplicant+0);
                        /*07*/(!empty($applicant->date_birth)) ? ($fieldFilledApplicant+=1) : ($fieldFilledApplicant+0);
                        /*08*/(!empty($applicant->religion_id)) ? ($fieldFilledApplicant+=1) : ($fieldFilledApplicant+0);
                        /*09*/(!empty($applicant->citizenship_status)) ? ($fieldFilledApplicant+=1) : ($fieldFilledApplicant+0);
                        /*10*/(!empty($applicant->address_street)) ? ($fieldFilledApplicant+=1) : ($fieldFilledApplicant+0);
                        /*11*/(!empty($applicant->address_village)) ? ($fieldFilledApplicant+=1) : ($fieldFilledApplicant+0);
                        /*12*/(!empty($applicant->address_sub_district)) ? ($fieldFilledApplicant+=1) : ($fieldFilledApplicant+0);
                        /*13*/(!empty($applicant->address_city)) ? ($fieldFilledApplicant+=1) : ($fieldFilledApplicant+0);
                        /*14*/(!empty($applicant->address_province)) ? ($fieldFilledApplicant+=1) : ($fieldFilledApplicant+0);
                        /*15*/(!empty($applicant->phone_number)) ? ($fieldFilledApplicant+=1) : ($fieldFilledApplicant+0);
                        /*16*/(!empty($applicant->hobby)) ? ($fieldFilledApplicant+=1) : ($fieldFilledApplicant+0);
                        /*17*/(!empty($applicant->blood_type)) ? ($fieldFilledApplicant+=1) : ($fieldFilledApplicant+0);
                        /*18*/(!empty($applicant->height)) ? ($fieldFilledApplicant+=1) : ($fieldFilledApplicant+0);
                        /*19*/(!empty($applicant->weight)) ? ($fieldFilledApplicant+=1) : ($fieldFilledApplicant+0);
                        /*20*/(!empty($applicant->head_circle)) ? ($fieldFilledApplicant+=1) : ($fieldFilledApplicant+0);
                        /*21*/(!empty($applicant->illness)) ? ($fieldFilledApplicant+=1) : ($fieldFilledApplicant+0);
                        /*22*/(!empty($applicant->disability)) ? ($fieldFilledApplicant+=1) : ($fieldFilledApplicant+0);
                        /*23*///(!empty($applicant->description)) ? ($fieldFilledApplicant+=1) : ($fieldFilledApplicant+0);

                        $percentValueApplicant = ($fieldFilledApplicant == 0) ? 0 :ceil((($fieldFilledApplicant/$totalFieldApplicant)*100));
                ?>
                        <div class="g-mb-20" style="padding-right:10px; padding-left: 10px">
                            <h6 class="g-mb-10"><?= Html::a('<i class="fa fa-angle-right "></i> Biodata', ['applicant/profile','title'=>$applicant->title]);?>
                                <span class="float-right g-ml-10">
                                    <?php
                                        if(100-$percentValueApplicant==0){
                                            echo '<span class="u-label g-bg-cyan g-rounded-3"><i class="fa fa-check"></i></span>';
                                        }
                                        else{
                                            echo '<span class="u-label g-bg-orange g-rounded-3"><i class="fa fa-exclamation-triangle"></i> ' .(100-$percentValueApplicant).'%</span>';
                                        }
                                    ?>
                                </span>
                            </h6>
                            
                            <?= yii\bootstrap4\Progress::widget([
                                'percent' => $percentValueApplicant, 
                                'label' => $percentValueApplicant.'%',
                                'barOptions' => ['class' => 'g-bg-cyan']]) ?>
                            
                        </div>
                <?php } ?>
                
                <?php 
                    if(Yii::$app->params['Feat-Applicant-Almamater']){

                        $fieldFilledAlmamaterSD    = 0;              
                        $totalFieldAlmamaterSD     = 18;

                        /*01*/(!empty($applicantAlmamaterSD->title)) ? ($fieldFilledAlmamaterSD+=1) : ($fieldFilledAlmamaterSD+0);
                        /*02*/(!empty($applicantAlmamaterSD->national_school_principal_number)) ? ($fieldFilledAlmamaterSD+=1) : ($fieldFilledAlmamaterSD+0);
                        /*03*/(!empty($applicantAlmamaterSD->educational_stage_id)) ? ($fieldFilledAlmamaterSD+=1) : ($fieldFilledAlmamaterSD+0);
                        /*04*/(!empty($applicantAlmamaterSD->school_status)) ? ($fieldFilledAlmamaterSD+=1) : ($fieldFilledAlmamaterSD+0);                
                        /*05*/(!empty($applicantAlmamaterSD->national_registration_number)) ? ($fieldFilledAlmamaterSD+=1) : ($fieldFilledAlmamaterSD+0);
                        /*06*/(!empty($applicantAlmamaterSD->school_registration_number)) ? ($fieldFilledAlmamaterSD+=1) : ($fieldFilledAlmamaterSD+0);
                        /*07*/(!empty($applicantAlmamaterSD->date_graduation)) ? ($fieldFilledAlmamaterSD+=1) : ($fieldFilledAlmamaterSD+0);
                        /*08*/(!empty($applicantAlmamaterSD->study_time_length)) ? ($fieldFilledAlmamaterSD+=1) : ($fieldFilledAlmamaterSD+0);
                        /*09*/(!empty($applicantAlmamaterSD->tuition_payer)) ? ($fieldFilledAlmamaterSD+=1) : ($fieldFilledAlmamaterSD+0);

                        /*10*///(!empty($applicantAlmamaterSD->certificate_serial_number)) ? ($fieldFilledAlmamaterSD+=1) : ($fieldFilledAlmamaterSD+0);
                        /*11*///(!empty($applicantAlmamaterSD->examination_serial_number)) ? ($fieldFilledAlmamaterSD+=1) : ($fieldFilledAlmamaterSD+0);
                        /*12*///(!empty($applicantAlmamaterSD->examination_card_number)) ? ($fieldFilledAlmamaterSD+=1) : ($fieldFilledAlmamaterSD+0);                

                        /*13*/(!empty($applicantAlmamaterSD->address_street)) ? ($fieldFilledAlmamaterSD+=1) : ($fieldFilledAlmamaterSD+0);
                        /*14*/(!empty($applicantAlmamaterSD->address_village)) ? ($fieldFilledAlmamaterSD+=1) : ($fieldFilledAlmamaterSD+0);
                        /*15*/(!empty($applicantAlmamaterSD->address_sub_district)) ? ($fieldFilledAlmamaterSD+=1) : ($fieldFilledAlmamaterSD+0);
                        /*16*/(!empty($applicantAlmamaterSD->address_city)) ? ($fieldFilledAlmamaterSD+=1) : ($fieldFilledAlmamaterSD+0);
                        /*17*/(!empty($applicantAlmamaterSD->address_province)) ? ($fieldFilledAlmamaterSD+=1) : ($fieldFilledAlmamaterSD+0);                

                        /*18*/(!empty($applicantAlmamaterSD->residence_id)) ? ($fieldFilledAlmamaterSD+=1) : ($fieldFilledAlmamaterSD+0);                
                        /*19*/(!empty($applicantAlmamaterSD->transportation_id)) ? ($fieldFilledAlmamaterSD+=1) : ($fieldFilledAlmamaterSD+0);
                        /*20*/(!empty($applicantAlmamaterSD->distance)) ? ($fieldFilledAlmamaterSD+=1) : ($fieldFilledAlmamaterSD+0);

                        /*21*/(!empty($applicantAlmamaterSD->phone_number)) ? ($fieldFilledAlmamaterSD+=1) : ($fieldFilledAlmamaterSD+0);
                        /*22*///(!empty($applicantAlmamaterSD->description)) ? ($fieldFilledAlmamaterSD+=1) : ($fieldFilledAlmamaterSD+0);

                        $percentValueAlmamaterSD = ($fieldFilledAlmamaterSD == 0) ? 0 :ceil((($fieldFilledAlmamaterSD/$totalFieldAlmamaterSD)*100));
                ?>
                
                        <div class="g-mb-20" style="padding-right:10px; padding-left: 10px">
                            <h6 class="g-mb-10"><?= Html::a('<i class="fa fa-angle-right "></i> Asal SD Sederajat', ['applicant/almamater','edu'=> EducationalStage::SD_SEDERAJAT,'title'=>$applicant->title]);?>
                                <span class="float-right g-ml-10">
                                    <?php
                                        if(100-$percentValueAlmamaterSD==0){
                                            echo '<span class="u-label g-bg-cyan g-rounded-3"><i class="fa fa-check"></i></span>';
                                        }
                                        else{
                                            echo '<span class="u-label g-bg-orange g-rounded-3"><i class="fa fa-exclamation-triangle"></i> ' .(100-$percentValueAlmamaterSD).'%</span>';
                                        }
                                    ?>
                                </span>
                            </h6>
                            
                            <?= yii\bootstrap4\Progress::widget([
                                'percent' => $percentValueAlmamaterSD, 
                                'label' => $percentValueAlmamaterSD.'%',
                                'barOptions' => ['class' => 'g-bg-cyan']]) ?>
                        </div>

                <?php } ?>                 
                
                <?php 
                    if(Yii::$app->params['Feat-Applicant-Almamater']){

                        $fieldFilled     = 0;              
                        $totalField     = 18;

                        /*01*/(!empty($applicantAlmamaterSMP->title)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*02*/(!empty($applicantAlmamaterSMP->national_school_principal_number)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*03*/(!empty($applicantAlmamaterSMP->educational_stage_id)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*04*/(!empty($applicantAlmamaterSMP->school_status)) ? ($fieldFilled+=1) : ($fieldFilled+0);                
                        /*05*/(!empty($applicantAlmamaterSMP->national_registration_number)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*06*/(!empty($applicantAlmamaterSMP->school_registration_number)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*07*/(!empty($applicantAlmamaterSMP->date_graduation)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*08*/(!empty($applicantAlmamaterSMP->study_time_length)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*09*/(!empty($applicantAlmamaterSMP->tuition_payer)) ? ($fieldFilled+=1) : ($fieldFilled+0);

                        /*10*///(!empty($applicantAlmamaterSMP->certificate_serial_number)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*11*///(!empty($applicantAlmamaterSMP->examination_serial_number)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*12*///(!empty($applicantAlmamaterSMP->examination_card_number)) ? ($fieldFilled+=1) : ($fieldFilled+0);                

                        /*13*/(!empty($applicantAlmamaterSMP->address_street)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*14*/(!empty($applicantAlmamaterSMP->address_village)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*15*/(!empty($applicantAlmamaterSMP->address_sub_district)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*16*/(!empty($applicantAlmamaterSMP->address_city)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*17*/(!empty($applicantAlmamaterSMP->address_province)) ? ($fieldFilled+=1) : ($fieldFilled+0);                

                        /*18*/(!empty($applicantAlmamaterSMP->residence_id)) ? ($fieldFilled+=1) : ($fieldFilled+0);                
                        /*19*/(!empty($applicantAlmamaterSMP->transportation_id)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*20*/(!empty($applicantAlmamaterSMP->distance)) ? ($fieldFilled+=1) : ($fieldFilled+0);

                        /*21*/(!empty($applicantAlmamaterSMP->phone_number)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*22*///(!empty($applicantAlmamaterSMP->description)) ? ($fieldFilled+=1) : ($fieldFilled+0);

                        $percentValueAlmamaterSMP = ($fieldFilled == 0) ? 0 :ceil((($fieldFilled/$totalField)*100));
                ?>
                
                        <div class="g-mb-20" style="padding-right:10px; padding-left: 10px">
                            <h6 class="g-mb-10"><?= Html::a('<i class="fa fa-angle-right "></i> Asal SMP Sederajat', ['applicant/almamater','edu'=> EducationalStage::SMP_SEDERAJAT,'title'=>$applicant->title]);?>
                                <span class="float-right g-ml-10">
                                    <?php
                                        if(100-$percentValueAlmamaterSMP==0){
                                            echo '<span class="u-label g-bg-cyan g-rounded-3"><i class="fa fa-check"></i></span>';
                                        }
                                        else{
                                            echo '<span class="u-label g-bg-orange g-rounded-3"><i class="fa fa-exclamation-triangle"></i> ' .(100-$percentValueAlmamaterSMP).'%</span>';
                                        }
                                    ?>
                                </span>
                            </h6>
                            
                            <?= yii\bootstrap4\Progress::widget([
                                'percent' => $percentValueAlmamaterSMP, 
                                'label' => $percentValueAlmamaterSMP.'%',
                                'barOptions' => ['class' => 'g-bg-cyan']]) ?>
                        </div>

                <?php } ?>
                
                
                <?php 
                    if(Yii::$app->params['Feat-Applicant-Family']){

                        $fieldFilledFather     = 0;              
                        $totalFieldFather     = 15;

                        /*01*/(!empty($applicantFather->title)) ? ($fieldFilledFather+=1) : ($fieldFilledFather+0);
                        /*02*/(!empty($applicantFather->identity_number)) ? ($fieldFilledFather+=1) : ($fieldFilledFather+0);
                        /*03*/(!empty($applicantFather->birth_place)) ? ($fieldFilledFather+=1) : ($fieldFilledFather+0);
                        /*04*/(!empty($applicantFather->date_birth)) ? ($fieldFilledFather+=1) : ($fieldFilledFather+0);
                        /*05*/(!empty($applicantFather->religion_id)) ? ($fieldFilledFather+=1) : ($fieldFilledFather+0);
                        /*06*/(!empty($applicantFather->educational_stage_id)) ? ($fieldFilledFather+=1) : ($fieldFilledFather+0);
                        /*07*/(!empty($applicantFather->occupation_id)) ? ($fieldFilledFather+=1) : ($fieldFilledFather+0);
                        /*08*/(!empty($applicantFather->income_id)) ? ($fieldFilledFather+=1) : ($fieldFilledFather+0);
                        /*09*/(!empty($applicantFather->phone_number)) ? ($fieldFilledFather+=1) : ($fieldFilledFather+0);
                        /*10*/(!empty($applicantFather->citizenship_status)) ? ($fieldFilledFather+=1) : ($fieldFilledFather+0);
                        /*11*/(!empty($applicantFather->address_street)) ? ($fieldFilledFather+=1) : ($fieldFilledFather+0);
                        /*12*/(!empty($applicantFather->address_village)) ? ($fieldFilledFather+=1) : ($fieldFilledFather+0);
                        /*13*/(!empty($applicantFather->address_sub_district)) ? ($fieldFilledFather+=1) : ($fieldFilledFather+0);
                        /*14*/(!empty($applicantFather->address_city)) ? ($fieldFilledFather+=1) : ($fieldFilledFather+0);
                        /*15*/(!empty($applicantFather->address_province)) ? ($fieldFilledFather+=1) : ($fieldFilledFather+0);
                        /*16*///(!empty($applicantFather->description)) ? ($fieldFilledFather+=1) : ($fieldFilledFather+0);
                        $percentValueFather = ($fieldFilledFather == 0) ? 0 :ceil((($fieldFilledFather/$totalFieldFather)*100));
                ?>
                
                        <div class="g-mb-20" style="padding-right:10px; padding-left: 10px">
                            <h6 class="g-mb-10"><?= Html::a('<i class="fa fa-angle-right "></i> Data Ayah', ['applicant/family','type'=>ApplicantFamily::FAMILY_TYPE_FATHER,'title'=>$applicant->title]);?>
                                <span class="float-right g-ml-10">
                                    <?php
                                        if(100-$percentValueFather==0){
                                            echo '<span class="u-label g-bg-cyan g-rounded-3"><i class="fa fa-check"></i></span>';
                                        }
                                        else{
                                            echo '<span class="u-label g-bg-orange g-rounded-3"><i class="fa fa-exclamation-triangle"></i> ' .(100-$percentValueFather).'%</span>';
                                        }
                                    ?>
                                </span>
                            </h6>
                            
                            <?= yii\bootstrap4\Progress::widget([
                                'percent' => $percentValueFather, 
                                'label' => $percentValueFather.'%',
                                'barOptions' => ['class' => 'g-bg-cyan']]) ?>
                        </div>                
    
                <?php } ?>                 
                
                
                <?php 
                    if(Yii::$app->params['Feat-Applicant-Family']){

                        $fieldFilledMother     = 0;              
                        $totalFieldMother     = 15;

                        /*01*/(!empty($applicantMother->title)) ? ($fieldFilledMother+=1) : ($fieldFilledMother+0);
                        /*02*/(!empty($applicantMother->identity_number)) ? ($fieldFilledMother+=1) : ($fieldFilledMother+0);
                        /*03*/(!empty($applicantMother->birth_place)) ? ($fieldFilledMother+=1) : ($fieldFilledMother+0);
                        /*04*/(!empty($applicantMother->date_birth)) ? ($fieldFilledMother+=1) : ($fieldFilledMother+0);
                        /*05*/(!empty($applicantMother->religion_id)) ? ($fieldFilledMother+=1) : ($fieldFilledMother+0);
                        /*06*/(!empty($applicantMother->educational_stage_id)) ? ($fieldFilledMother+=1) : ($fieldFilledMother+0);
                        /*07*/(!empty($applicantMother->occupation_id)) ? ($fieldFilledMother+=1) : ($fieldFilledMother+0);
                        /*08*/(!empty($applicantMother->income_id)) ? ($fieldFilledMother+=1) : ($fieldFilledMother+0);
                        /*09*/(!empty($applicantMother->phone_number)) ? ($fieldFilledMother+=1) : ($fieldFilledMother+0);
                        /*10*/(!empty($applicantMother->citizenship_status)) ? ($fieldFilledMother+=1) : ($fieldFilledMother+0);
                        /*11*/(!empty($applicantMother->address_street)) ? ($fieldFilledMother+=1) : ($fieldFilledMother+0);
                        /*12*/(!empty($applicantMother->address_village)) ? ($fieldFilledMother+=1) : ($fieldFilledMother+0);
                        /*13*/(!empty($applicantMother->address_sub_district)) ? ($fieldFilledMother+=1) : ($fieldFilledMother+0);
                        /*14*/(!empty($applicantMother->address_city)) ? ($fieldFilledMother+=1) : ($fieldFilledMother+0);
                        /*15*/(!empty($applicantMother->address_province)) ? ($fieldFilledMother+=1) : ($fieldFilledMother+0);
                        /*16*///(!empty($applicantMother->description)) ? ($fieldFilledMother+=1) : ($fieldFilledMother+0);
                        $percentValueMother = ($fieldFilledMother == 0) ? 0 :ceil((($fieldFilledMother/$totalFieldMother)*100));
                ?>
                
                        <div class="g-mb-20" style="padding-right:10px; padding-left: 10px">
                            <h6 class="g-mb-10"><?= Html::a('<i class="fa fa-angle-right "></i> Data Ibu', ['applicant/family','type'=>ApplicantFamily::FAMILY_TYPE_MOTHER,'title'=>$applicant->title]);?>
                                <span class="float-right g-ml-10">
                                    <?php
                                        if(100-$percentValueMother==0){
                                            echo '<span class="u-label g-bg-cyan g-rounded-3"><i class="fa fa-check"></i></span>';
                                        }
                                        else{
                                            echo '<span class="u-label g-bg-orange g-rounded-3"><i class="fa fa-exclamation-triangle"></i> ' .(100-$percentValueMother).'%</span>';
                                        }
                                    ?>
                                </span>
                            </h6>
                            
                            <?= yii\bootstrap4\Progress::widget([
                                'percent' => $percentValueMother, 
                                'label' => $percentValueMother.'%',
                                'barOptions' => ['class' => 'g-bg-cyan']]) ?>
                        </div>

                <?php } ?> 
                
                <?php 
                    if(Yii::$app->params['Feat-Applicant-Family']){

                        $fieldFilledGuardian     = 0;              
                        $totalFieldGuardian     = 15;

                        /*01*/(!empty($applicantGuardian->title)) ? ($fieldFilledGuardian+=1) : ($fieldFilledGuardian+0);
                        /*02*/(!empty($applicantGuardian->identity_number)) ? ($fieldFilledGuardian+=1) : ($fieldFilledGuardian+0);
                        /*03*/(!empty($applicantGuardian->birth_place)) ? ($fieldFilledGuardian+=1) : ($fieldFilledGuardian+0);
                        /*04*/(!empty($applicantGuardian->date_birth)) ? ($fieldFilledGuardian+=1) : ($fieldFilledGuardian+0);
                        /*05*/(!empty($applicantGuardian->religion_id)) ? ($fieldFilledGuardian+=1) : ($fieldFilledGuardian+0);
                        /*06*/(!empty($applicantGuardian->educational_stage_id)) ? ($fieldFilledGuardian+=1) : ($fieldFilledGuardian+0);
                        /*07*/(!empty($applicantGuardian->occupation_id)) ? ($fieldFilledGuardian+=1) : ($fieldFilledGuardian+0);
                        /*08*/(!empty($applicantGuardian->income_id)) ? ($fieldFilledGuardian+=1) : ($fieldFilledGuardian+0);
                        /*09*/(!empty($applicantGuardian->phone_number)) ? ($fieldFilledGuardian+=1) : ($fieldFilledGuardian+0);
                        /*10*/(!empty($applicantGuardian->citizenship_status)) ? ($fieldFilledGuardian+=1) : ($fieldFilledGuardian+0);
                        /*11*/(!empty($applicantGuardian->address_street)) ? ($fieldFilledGuardian+=1) : ($fieldFilledGuardian+0);
                        /*12*/(!empty($applicantGuardian->address_village)) ? ($fieldFilledGuardian+=1) : ($fieldFilledGuardian+0);
                        /*13*/(!empty($applicantGuardian->address_sub_district)) ? ($fieldFilledGuardian+=1) : ($fieldFilledGuardian+0);
                        /*14*/(!empty($applicantGuardian->address_city)) ? ($fieldFilledGuardian+=1) : ($fieldFilledGuardian+0);
                        /*15*/(!empty($applicantGuardian->address_province)) ? ($fieldFilledGuardian+=1) : ($fieldFilledGuardian+0);
                        /*16*///(!empty($applicantGuardian->description)) ? ($fieldFilledGuardian+=1) : ($fieldFilledGuardian+0);
                        $percentValueGuardian = ($fieldFilledGuardian == 0) ? 0 :ceil((($fieldFilledGuardian/$totalFieldGuardian)*100));
                ?>
                
                        <div class="g-mb-20" style="padding-right:10px; padding-left: 10px">
                            <h6 class="g-mb-10"><?= Html::a('<i class="fa fa-angle-right "></i> Data Wali', ['applicant/family','type'=>ApplicantFamily::FAMILY_TYPE_GUARDIAN,'title'=>$applicant->title]);?>
                                <span class="float-right g-ml-10">
                                    <?php
                                        if(100-$percentValueGuardian==0){
                                            echo '<span class="u-label g-bg-cyan g-rounded-3"><i class="fa fa-check"></i></span>';
                                        }
                                        else{
                                            echo '<span class="u-label g-bg-orange g-rounded-3"><i class="fa fa-exclamation-triangle"></i> ' .(100-$percentValueGuardian).'%</span>';
                                        }
                                    ?>
                                </span>
                            </h6>
                            
                            <?= yii\bootstrap4\Progress::widget([
                                'percent' => $percentValueGuardian, 
                                'label' => $percentValueGuardian.'%',
                                'barOptions' => ['class' => 'g-bg-cyan']]) ?>
                        </div>                

                <?php } ?>
                
                <?php 
                    if(Yii::$app->params['Feat-Applicant-Grade']){

                        $fieldFilledGrade     = 0;              
                        $totalFieldGrade     = count($semesters)*count($courses);


                        foreach ($semesters as $semesterModel) {    
                            foreach ($courses as $courseModel) {

                                $applicantGrade = \backend\models\ApplicantGrade::find()->where([
                                    'applicant_id'=>$applicant->id,
                                    'semester_id'=>$semesterModel->id,
                                    'course_id'=>$courseModel->id,
                                ])->one();

                                if(!empty($applicantGrade)){
                                    /*01*/($applicantGrade->grade > 0) ? ($fieldFilledGrade+=1) : ($fieldFilledGrade+0);
                                }
                            }

                        }

                        $percentValueGrade = ($fieldFilledGrade == 0) ? 0 :ceil((($fieldFilledGrade/$totalFieldGrade)*100));
                ?>
                        <div class="g-mb-20" style="padding-right:10px; padding-left: 10px">
                            <h6 class="g-mb-10"><?= Html::a('<i class="fa fa-angle-right "></i> Data Raport ', ['applicant/recapitulation','title'=>$semesterModel->title]);?>
                                <span class="float-right g-ml-10">
                                    <?php
                                        if(100-$percentValueGrade==0){
                                            echo '<span class="u-label g-bg-cyan g-rounded-3"><i class="fa fa-check"></i></span>';
                                        }
                                        else{
                                            echo '<span class="u-label g-bg-orange g-rounded-3"><i class="fa fa-exclamation-triangle"></i> ' .(100-$percentValueGrade).'%</span>';
                                        }
                                    ?>
                                </span>
                            </h6>
                            
                            <?= yii\bootstrap4\Progress::widget([
                                'percent' => $percentValueGrade, 
                                'label' => $percentValueGrade.'%',
                                'barOptions' => ['class' => 'g-bg-cyan']]) ?>
                        </div> 
                <?php } ?>                

                
                <?php
                    $percentValue = $percentValueApplicant + $percentValueAlmamaterSD + 
                            $percentValueAlmamaterSMP + $percentValueFather + 
                            $percentValueMother + $percentValueGuardian + $percentValueGrade;
                    
                    $allData    = 700;
                    $minimum    = 90;
                    $allPercent = ceil(($percentValue/$allData)*100);

                    $isFinalDisabled = ($allPercent > $minimum) ? '':'disabled';

                    $finalDisplayStatus = ($finalStatus == Applicant::FINAL_STATUS_YES) ? 
                                                    '<button type="button" class="btn btn-md btn-'.$buttonLabel.'" disabled>'.$buttonIcon.' '.$buttonText.'</button>'
                                                    : 
                                                    Html::a($buttonIcon.' '.$buttonText, ['final','title'=>$applicant->title], ['data-method' => 'POST', 'data-confirm'=>'Data setelah finalisasi tidak bisa diedit. Lanjutkan?','class' => 'btn btn-'.$buttonLabel.' '.$isFinalDisabled]) ;

                    $printBerkasDisplay = ($finalStatus == Applicant::FINAL_STATUS_YES) ? 
                                                    Html::a('<i class="fa fa-print"></i> Print Berkas', ['print-document','title'=>$applicant->title], ['class' => 'btn btn-success', 'target' => '_blank']) 
                                                    :
                                                    '<button type="button" class="btn btn-md btn-success" disabled><i class="fa fa-print"></i> Print Berkas</button>';

                    $printKartuDisplay  = ($finalStatus == Applicant::FINAL_STATUS_YES) ? 
                                                    Html::a('<i class="fa fa-print"></i> Print Kartu', ['print-card','title'=>$applicant->title], ['class' => 'btn btn-success', 'target' => '_blank']) 
                                                    :
                                                    '<button type="button" class="btn btn-md btn-success" disabled><i class="fa fa-print"></i> Print Kartu</button>';

                ?>
                
                <div class="g-mb-20" style="padding-right:10px; padding-left: 10px">
                    <h4>Status Data <?= $allPercent.'%';?> / Min <?=$minimum.'%';?>
                        <span class="pull pull-right padding-bottom-large">
                            <?php if ($dateToday > $dateDue) { ?>
                                Pendaftaran ditutup. <?= $finalTitle.' '.$printBerkasDisplay.' '.$printKartuDisplay; ?>
                            <?php } else {?>
                                <?= $finalDisplayStatus.' '.$printBerkasDisplay.' '.$printKartuDisplay; ?>
                            <?php } ?>
                        </span>
                    </h4>
                    
                </div>
            </div>
            <!-- End Panel Body -->
        </div>    
    </div>
</div>
<!-- End Info Panel -->

