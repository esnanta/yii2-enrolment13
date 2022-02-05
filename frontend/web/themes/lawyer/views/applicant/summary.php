<?php

use yii\helpers\Html;

use backend\models\Applicant;
use backend\models\ApplicantFamily;

/**
 * @var yii\web\View $this
 * @var backend\models\Applicant $applicant
 */

$this->title = $applicant->title;
//$this->params['breadcrumbs'][] = ['label' => 'Applicants', 'url' => ['index']];
//$this->params['breadcrumbs'][] = $this->title;

$dateToday          = time();
$dateDue            = strtotime(Yii::$app->params['Register_Date_Due']);

$finalStatus        = $applicant->final_status;
$finalTitle         = ($finalStatus == Applicant::FINAL_STATUS_YES) ? 'Finalisasi pada '.Yii::$app->formatter->format($applicant->date_final, 'datetime') : 'Belum Finalisasi';
$buttonText         = ($finalStatus == Applicant::FINAL_STATUS_YES) ? 'Finalisasi pada '.Yii::$app->formatter->format($applicant->date_final, 'datetime') : 'Finalisasi';
$buttonIcon         = ($finalStatus == Applicant::FINAL_STATUS_YES) ? '<i class="fa fa-check"></i>' :'<i class="fa fa-exclamation-circle"></i>';
$buttonLabel        = ($finalStatus == Applicant::FINAL_STATUS_YES) ? 'primary' :'danger';

$finalDisplayStatus         = ($finalStatus == Applicant::FINAL_STATUS_YES) ? 
                                '<button type="button" class="btn btn-md btn-'.$buttonLabel.'" disabled>'.$buttonIcon.' '.$buttonText.'</button>'
                                : 
                                Html::a($buttonIcon.' '.$buttonText, ['final','title'=>$applicant->title], ['data-method' => 'POST', 'data-confirm'=>'Data setelah finalisasi tidak bisa diedit. Lanjutkan?','class' => 'btn btn-'.$buttonLabel]) ;

$printBerkasDisplay   = ($finalStatus == Applicant::FINAL_STATUS_YES) ? 
                                Html::a('<i class="fa fa-print"></i> Print Berkas', ['print-document','title'=>$applicant->title], ['class' => 'btn btn-success', 'target' => '_blank']) 
                                :
                                '<button type="button" class="btn btn-md btn-success" disabled><i class="fa fa-print"></i> Print Berkas</button>';

$printKartuDisplay   = ($finalStatus == Applicant::FINAL_STATUS_YES) ? 
                                Html::a('<i class="fa fa-print"></i> Print Kartu', ['print-card','title'=>$applicant->title], ['class' => 'btn btn-success', 'target' => '_blank']) 
                                :
                                '<button type="button" class="btn btn-md btn-success" disabled><i class="fa fa-print"></i> Print Kartu</button>';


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
        
        <div class="card border-0 rounded-0 g-mb-50">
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

                        $fieldFilled     = 0;              
                        $totalField     = 22;

                        /*01*/(!empty($applicant->family_card_number)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*02*/(!empty($applicant->identity_number)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*03*/(!empty($applicant->birth_certificate_number)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*04*/(!empty($applicant->title)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*05*/(!empty($applicant->gender_status)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*06*/(!empty($applicant->birth_place)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*07*/(!empty($applicant->date_birth)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*08*/(!empty($applicant->religion_id)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*09*/(!empty($applicant->citizenship_status)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*10*/(!empty($applicant->address_street)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*11*/(!empty($applicant->address_village)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*12*/(!empty($applicant->address_sub_district)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*13*/(!empty($applicant->address_city)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*14*/(!empty($applicant->address_province)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*15*/(!empty($applicant->phone_number)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*16*/(!empty($applicant->hobby)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*17*/(!empty($applicant->blood_type)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*18*/(!empty($applicant->height)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*19*/(!empty($applicant->weight)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*20*/(!empty($applicant->head_circle)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*21*/(!empty($applicant->illness)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*22*/(!empty($applicant->disability)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*23*///(!empty($applicant->description)) ? ($fieldFilled+=1) : ($fieldFilled+0);

                        $percentValue = ($fieldFilled == 0) ? 0 :ceil((($fieldFilled/$totalField)*100));
                ?>
                        <div class="g-mb-20" style="padding-right:10px; padding-left: 10px">
                            <h6 class="g-mb-10"><?= Html::a('<i class="fa fa-angle-right "></i> Biodata', ['applicant/profile','title'=>$applicant->title]);?>
                                <span class="float-right g-ml-10">
                                    <?php
                                        if(100-$percentValue==0){
                                            echo '<span class="u-label g-bg-cyan g-rounded-3"><i class="fa fa-check"></i></span>';
                                        }
                                        else{
                                            echo '<span class="u-label g-bg-orange g-rounded-3">Belum diisi ' .(100-$percentValue).'%. Harap dilengkapi.</span>';
                                        }
                                    ?>
                                </span>
                            </h6>
                            
                            <?= yii\bootstrap4\Progress::widget([
                                'percent' => $percentValue, 
                                'label' => $percentValue.'%',
                                'barOptions' => ['class' => 'g-bg-cyan']]) ?>
                            
                        </div>
                <?php } ?>
                
                <?php 
                    if(Yii::$app->params['Feat-Applicant-Almamater']){

                        $fieldFilled     = 0;              
                        $totalField     = 18;

                        /*01*/(!empty($applicantAlmamater->title)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*02*/(!empty($applicantAlmamater->national_school_principal_number)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*03*/(!empty($applicantAlmamater->educational_stage_id)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*04*/(!empty($applicantAlmamater->school_status)) ? ($fieldFilled+=1) : ($fieldFilled+0);                
                        /*05*/(!empty($applicantAlmamater->national_registration_number)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*06*/(!empty($applicantAlmamater->school_registration_number)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*07*/(!empty($applicantAlmamater->date_graduation)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*08*/(!empty($applicantAlmamater->study_time_length)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*09*/(!empty($applicantAlmamater->tuition_payer)) ? ($fieldFilled+=1) : ($fieldFilled+0);

                        /*10*///(!empty($applicantAlmamater->certificate_serial_number)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*11*///(!empty($applicantAlmamater->examination_serial_number)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*12*///(!empty($applicantAlmamater->examination_card_number)) ? ($fieldFilled+=1) : ($fieldFilled+0);                

                        /*13*/(!empty($applicantAlmamater->address_street)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*14*/(!empty($applicantAlmamater->address_village)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*15*/(!empty($applicantAlmamater->address_sub_district)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*16*/(!empty($applicantAlmamater->address_city)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*17*/(!empty($applicantAlmamater->address_province)) ? ($fieldFilled+=1) : ($fieldFilled+0);                

                        /*18*/(!empty($applicantAlmamater->residence_id)) ? ($fieldFilled+=1) : ($fieldFilled+0);                
                        /*19*/(!empty($applicantAlmamater->transportation_id)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*20*/(!empty($applicantAlmamater->distance)) ? ($fieldFilled+=1) : ($fieldFilled+0);

                        /*21*/(!empty($applicantAlmamater->phone_number)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*22*///(!empty($applicantAlmamater->description)) ? ($fieldFilled+=1) : ($fieldFilled+0);

                        $percentValue = ($fieldFilled == 0) ? 0 :ceil((($fieldFilled/$totalField)*100));
                ?>
                
                        <div class="g-mb-20" style="padding-right:10px; padding-left: 10px">
                            <h6 class="g-mb-10"><?= Html::a('<i class="fa fa-angle-right "></i> Asal Sekolah', ['applicant/almamater','title'=>$applicant->title]);?>
                                <span class="float-right g-ml-10">
                                    <?php
                                        if(100-$percentValue==0){
                                            echo '<span class="u-label g-bg-cyan g-rounded-3"><i class="fa fa-check"></i></span>';
                                        }
                                        else{
                                            echo '<span class="u-label g-bg-orange g-rounded-3">Belum diisi ' .(100-$percentValue).'%. Harap dilengkapi.</span>';
                                        }
                                    ?>
                                </span>
                            </h6>
                            
                            <?= yii\bootstrap4\Progress::widget([
                                'percent' => $percentValue, 
                                'label' => $percentValue.'%',
                                'barOptions' => ['class' => 'g-bg-cyan']]) ?>
                        </div>

                <?php } ?>                 
                
                
                <?php 
                    if(Yii::$app->params['Feat-Applicant-Family']){

                        $fieldFilled     = 0;              
                        $totalField     = 15;

                        /*01*/(!empty($applicantFather->title)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*02*/(!empty($applicantFather->identity_number)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*03*/(!empty($applicantFather->birth_place)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*04*/(!empty($applicantFather->date_birth)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*05*/(!empty($applicantFather->religion_id)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*06*/(!empty($applicantFather->educational_stage_id)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*07*/(!empty($applicantFather->occupation_id)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*08*/(!empty($applicantFather->income_id)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*09*/(!empty($applicantFather->phone_number)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*10*/(!empty($applicantFather->citizenship_status)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*11*/(!empty($applicantFather->address_street)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*12*/(!empty($applicantFather->address_village)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*13*/(!empty($applicantFather->address_sub_district)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*14*/(!empty($applicantFather->address_city)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*15*/(!empty($applicantFather->address_province)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*16*///(!empty($applicantFather->description)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        $percentValue = ($fieldFilled == 0) ? 0 :ceil((($fieldFilled/$totalField)*100));
                ?>
                
                        <div class="g-mb-20" style="padding-right:10px; padding-left: 10px">
                            <h6 class="g-mb-10"><?= Html::a('<i class="fa fa-angle-right "></i> Data Ayah', ['applicant/family','type'=>ApplicantFamily::FAMILY_TYPE_FATHER,'title'=>$applicant->title]);?>
                                <span class="float-right g-ml-10">
                                    <?php
                                        if(100-$percentValue==0){
                                            echo '<span class="u-label g-bg-cyan g-rounded-3"><i class="fa fa-check"></i></span>';
                                        }
                                        else{
                                            echo '<span class="u-label g-bg-orange g-rounded-3">Belum diisi ' .(100-$percentValue).'%. Harap dilengkapi.</span>';
                                        }
                                    ?>
                                </span>
                            </h6>
                            
                            <?= yii\bootstrap4\Progress::widget([
                                'percent' => $percentValue, 
                                'label' => $percentValue.'%',
                                'barOptions' => ['class' => 'g-bg-cyan']]) ?>
                        </div>                
    
                <?php } ?>                 
                
                
                <?php 
                    if(Yii::$app->params['Feat-Applicant-Family']){

                        $fieldFilled     = 0;              
                        $totalField     = 15;

                        /*01*/(!empty($applicantMother->title)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*02*/(!empty($applicantMother->identity_number)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*03*/(!empty($applicantMother->birth_place)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*04*/(!empty($applicantMother->date_birth)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*05*/(!empty($applicantMother->religion_id)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*06*/(!empty($applicantMother->educational_stage_id)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*07*/(!empty($applicantMother->occupation_id)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*08*/(!empty($applicantMother->income_id)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*09*/(!empty($applicantMother->phone_number)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*10*/(!empty($applicantMother->citizenship_status)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*11*/(!empty($applicantMother->address_street)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*12*/(!empty($applicantMother->address_village)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*13*/(!empty($applicantMother->address_sub_district)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*14*/(!empty($applicantMother->address_city)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*15*/(!empty($applicantMother->address_province)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*16*///(!empty($applicantMother->description)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        $percentValue = ($fieldFilled == 0) ? 0 :ceil((($fieldFilled/$totalField)*100));
                ?>
                
                        <div class="g-mb-20" style="padding-right:10px; padding-left: 10px">
                            <h6 class="g-mb-10"><?= Html::a('<i class="fa fa-angle-right "></i> Data Ibu', ['applicant/family','type'=>ApplicantFamily::FAMILY_TYPE_MOTHER,'title'=>$applicant->title]);?>
                                <span class="float-right g-ml-10">
                                    <?php
                                        if(100-$percentValue==0){
                                            echo '<span class="u-label g-bg-cyan g-rounded-3"><i class="fa fa-check"></i></span>';
                                        }
                                        else{
                                            echo '<span class="u-label g-bg-orange g-rounded-3">Belum diisi ' .(100-$percentValue).'%. Harap dilengkapi.</span>';
                                        }
                                    ?>
                                </span>
                            </h6>
                            
                            <?= yii\bootstrap4\Progress::widget([
                                'percent' => $percentValue, 
                                'label' => $percentValue.'%',
                                'barOptions' => ['class' => 'g-bg-cyan']]) ?>
                        </div>

                <?php } ?> 
                
                <?php 
                    if(Yii::$app->params['Feat-Applicant-Family']){

                        $fieldFilled     = 0;              
                        $totalField     = 15;

                        /*01*/(!empty($applicantGuardian->title)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*02*/(!empty($applicantGuardian->identity_number)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*03*/(!empty($applicantGuardian->birth_place)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*04*/(!empty($applicantGuardian->date_birth)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*05*/(!empty($applicantGuardian->religion_id)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*06*/(!empty($applicantGuardian->educational_stage_id)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*07*/(!empty($applicantGuardian->occupation_id)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*08*/(!empty($applicantGuardian->income_id)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*09*/(!empty($applicantGuardian->phone_number)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*10*/(!empty($applicantGuardian->citizenship_status)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*11*/(!empty($applicantGuardian->address_street)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*12*/(!empty($applicantGuardian->address_village)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*13*/(!empty($applicantGuardian->address_sub_district)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*14*/(!empty($applicantGuardian->address_city)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*15*/(!empty($applicantGuardian->address_province)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        /*16*///(!empty($applicantGuardian->description)) ? ($fieldFilled+=1) : ($fieldFilled+0);
                        $percentValue = ($fieldFilled == 0) ? 0 :ceil((($fieldFilled/$totalField)*100));
                ?>
                
                        <div class="g-mb-20" style="padding-right:10px; padding-left: 10px">
                            <h6 class="g-mb-10"><?= Html::a('<i class="fa fa-angle-right "></i> Data Wali', ['applicant/family','type'=>ApplicantFamily::FAMILY_TYPE_GUARDIAN,'title'=>$applicant->title]);?>
                                <span class="float-right g-ml-10">
                                    <?php
                                        if(100-$percentValue==0){
                                            echo '<span class="u-label g-bg-cyan g-rounded-3"><i class="fa fa-check"></i></span>';
                                        }
                                        else{
                                            echo '<span class="u-label g-bg-orange g-rounded-3">Belum diisi ' .(100-$percentValue).'%. Harap dilengkapi.</span>';
                                        }
                                    ?>
                                </span>
                            </h6>
                            
                            <?= yii\bootstrap4\Progress::widget([
                                'percent' => $percentValue, 
                                'label' => $percentValue.'%',
                                'barOptions' => ['class' => 'g-bg-cyan']]) ?>
                        </div>                

                <?php } ?>
                
                <?php 
                    if(Yii::$app->params['Feat-Applicant-Grade']){

                        $fieldFilled     = 0;              
                        $totalField     = count($semesters)*count($courses);


                        foreach ($semesters as $semesterModel) {    
                            foreach ($courses as $courseModel) {

                                $applicantGrade = \backend\models\ApplicantGrade::find()->where([
                                    'applicant_id'=>$applicant->id,
                                    'semester_id'=>$semesterModel->id,
                                    'course_id'=>$courseModel->id,
                                ])->one();

                                if(!empty($applicantGrade)){
                                    /*01*/($applicantGrade->grade > 0) ? ($fieldFilled+=1) : ($fieldFilled+0);
                                }
                            }

                        }

                        $percentValue = ($fieldFilled == 0) ? 0 :ceil((($fieldFilled/$totalField)*100));
                ?>
                        <div class="g-mb-20" style="padding-right:10px; padding-left: 10px">
                            <h6 class="g-mb-10"><?= Html::a('<i class="fa fa-angle-right "></i> Data Raport ', ['applicant/recapitulation','title'=>$semesterModel->title]);?>
                                <span class="float-right g-ml-10">
                                    <?php
                                        if(100-$percentValue==0){
                                            echo '<span class="u-label g-bg-cyan g-rounded-3"><i class="fa fa-check"></i></span>';
                                        }
                                        else{
                                            echo '<span class="u-label g-bg-orange g-rounded-3">Belum diisi ' .(100-$percentValue).'%. Harap dilengkapi.</span>';
                                        }
                                    ?>
                                </span>
                            </h6>
                            
                            <?= yii\bootstrap4\Progress::widget([
                                'percent' => $percentValue, 
                                'label' => $percentValue.'%',
                                'barOptions' => ['class' => 'g-bg-cyan']]) ?>
                        </div> 
                <?php } ?>                
                
                <?php 
                    if(Yii::$app->params['Feat-Applicant-Document']){

                        $fieldFilled     = 0;              
                        $totalField     = count($documents);


                        foreach ($documents as $documentModel) {    
                            $applicantDocument = \backend\models\ApplicantDocument::find()->where([
                                'applicant_id'=>$applicant->id,
                                'document_id'=>$documentModel->id,
                            ])->one();

                            if(!empty($applicantDocument)){
                                /*01*/($applicantDocument->document_status == backend\models\ApplicantDocument::DOCUMENT_TYPE_YES) ? ($fieldFilled+=1) : ($fieldFilled+0);
                            }

                        }

                        $percentValue = ($fieldFilled == 0) ? 0 :ceil((($fieldFilled/$totalField)*100));
                ?>
                        <div class="g-mb-20" style="padding-right:10px; padding-left: 10px">
                            <h6 class="g-mb-10"><?= Html::a('<i class="fa fa-angle-right "></i> Data Sertifikat ', ['applicant/document','id'=>$documentModel->id,'title'=>$documentModel->title]);?>
                                <span class="float-right g-ml-10">
                                    <?php
                                        echo '<span class="u-label g-bg-cyan g-rounded-3"><i class="fa fa-check"></i></span>';
//                                        if(100-$percentValue==0){
//                                            //echo '<span class="u-label g-bg-cyan g-rounded-3"><i class="fa fa-check"></i></span>';
//                                        }
//                                        else{
//                                            //echo '<span class="u-label g-bg-orange g-rounded-3">Belum diisi ' .(100-$percentValue).'%. Harap dilengkapi.</span>';
//                                        }
                                    ?>
                                </span>
                            </h6>
                            
                            <?= yii\bootstrap4\Progress::widget([
                                'percent' => $percentValue, 
                                'label' => $percentValue.'%',
                                'barOptions' => ['class' => 'g-bg-cyan']]) ?>
                        </div>
                <?php } ?> 
            </div>
            <!-- End Panel Body -->
        </div>    
        
        <h4>Status Data 
            <span class="pull pull-right">
                <?php if ($dateToday > $dateDue) { ?>
                    Pendaftaran ditutup. <?= $finalTitle.' '.$printBerkasDisplay.' '.$printKartuDisplay; ?>
                <?php } else {?>
                    <?= $finalDisplayStatus.' '.$printBerkasDisplay.' '.$printKartuDisplay; ?>
                <?php } ?>
            </span>
        </h4>
        
    </div>
</div>
<!-- End Info Panel -->

