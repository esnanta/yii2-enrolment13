<?php
use yii\helpers\Html;
use kartik\grid\GridView;
use yii\widgets\Pjax;

$width1 = '5px';
$width2 = '300px';
?>


<!--Invoice Header-->
<div class="row invoice-header">
    <div class="col-xs-3">
        <?= Html::img(str_replace('frontend', 'backend', $logoLeft->getImageUrl()), ['class'=>'img-responsive','style'=>'width:100px;height:120px'])?> 
    </div>
    <div class="col-xs-6 invoice-numb text-center">
        <h3>Formulir Pendaftaran Siswa Baru</h3>
        <h3>SMA Negeri Modal Bangsa Arun</h3>
        <h3>Tahun Ajaran 2020/2019</h3>
    </div>
    <div class="col-xs-3">
        <?= Html::img(str_replace('frontend', 'backend', $logoRight->getImageUrl()), ['class'=>'img-responsive pull-right','style'=>'width:100px;height:120px'])?> 
    </div> 
</div>

<hr class="devider devider-db">

<!--Invoice Detials-->
<div class="row invoice-info">
    <div class="col-xs-3">
        <div class="tag-box tag-box-v3" style="padding:15px">
            <?= Html::img(str_replace('frontend', 'backend', $applicant->getImageUrl()), ['class'=>'img-responsive','style'=>'width:100%;height:175px'])?> 
        </div>
    </div>
    <div class="col-xs-9">
        <div class="tag-box tag-box-v3">
            <h4>
                Reg : <?=$applicant->record_number;?> - <?=$applicant->title;?>
                <span class="pull pull-right"><small><i class="fa fa-print"></i> <?= Yii::$app->formatter->format(time(), 'date'); ?></small></span>
            </h4>
            <div class="row">
                <div class="col-md-6 col-xs-6">
                    <table class="table table-striped">
                        <tbody>
                            <tr>
                                <td style="width: 50px">Alamat</td>
                                <td>: <?= $applicant->address_city.' '.$applicant->address_province;?></td>
                            </tr>   
                            <tr>
                                <td>Telpon</td>
                                <td>: <?= $applicant->phone_number;?></td>
                            </tr>   
                            <tr>
                                <td>Email</td>
                                <td>: <?= $applicant->email;?></td>
                            </tr>                    
                        </tbody>
                    </table>                      
                </div>
                <div class="col-md-6 col-xs-6">
                    <table class="table table-striped">
                        <tbody>
                            <tr>
                                <td style="width: 50px">Almamater</td>
                                <td>: <?= $applicantAlmamater->title;?></td>
                            </tr>   
                            <tr>
                                <td>Status</td>
                                <td>: <?= (empty($applicantAlmamater->school_status)) ? '-':$applicantAlmamater->getOneModule($applicantAlmamater->school_status);?></td>
                            </tr>   
                            <tr>
                                <td>Rata-rata</td>
                                <td>: <?= Yii::$app->formatter->asDecimal($applicant->sumAverage());?></td>
                            </tr>                    
                        </tbody>
                    </table>                          
                </div>
            </div>             
        </div>
    </div>
</div>
<!--End Invoice Detials-->

<?= $this->render('profile', [
    'model'             => $applicant,
    'userList'          => $userList,
    'religionList'      => $religionList,
    'citizenshipList'   => $citizenshipList,
    'ganderList'        => $ganderList,
    'bloodTypeList'     => $bloodTypeList,
    'childStatusList'   => $childStatusList,   
    'editMode'          => $editMode
]) 
?>



<?php if(!empty($applicantAcademic)){ ?>
    <hr class="devider devider-db">
    <?= $this->render('academic', [

        'model'                 => $applicantAcademic,
        'applicantList'         => $applicantList,
        'academicYearList'      => $academicYearList,
        'residenceList'         => $residenceList,
        'transportationList'    => $transportationList,
        'tuitionPayerList'      => $tuitionPayerList,

        'editMode'              => $editMode
    ]) 
    ?>
<?php }
    else{
?>
<!--        <hr class="devider devider-db">
        <div class="tag-box tag-box-v3">
            <p>Data Akademik Belum Diisi</p>
        </div>-->
<?php
    }
?>
    
    
<?php if(!empty($applicantAlmamater)){ ?>    
    <hr class="devider devider-db">

    <?= $this->render('almamater', [

        'model'                 => $applicantAlmamater,
        'applicantList'         => $applicantList,
        'educationalStageList'  => $educationalStageList,
        'schoolStatusList'      => $schoolStatusList,

        'editMode'              => $editMode
    ]) 
    ?>
<?php }
    else{
?>
        <hr class="devider devider-db">
        <div class="tag-box tag-box-v3">
            <p>Data Almamater Belum Diisi</p>
        </div>
<?php
    }
?>

    
<?php if(!empty($applicant->applicantGrades)){ ?>        
    <div class="panel panel-default margin-bottom-40">
        <div class="panel-heading">
            <h3 class="panel-title">Nilai Semester <span class="pull pull-right">Rata-rata : <?=$applicant->sumAverage();?> </span></h3>
        </div>
        <div class="panel-body">
            <table class="table table-hover table-bordered table-striped">
                <tbody>

                    <tr>
                        <th style="width:10px;min-width:0px">No</th>
                        <th><?=Yii::$app->params['Attribute_Course'];?></th>
                            <?php
                                foreach ($semesters as $i=>$semesterModel) { 
                            ?>                    
                                    <th><?=$semesterModel->title;?></th>
                            <?php } ?>
                    </tr>

                    <?php
                        foreach ($courses as $i=>$courseModel) { 
                    ?>
                            <tr>
                                <td><?= ($i+1) ;?></td>
                                <td><?= $courseModel->title;?></td> 
                                <?php
                                    foreach ($semesters as $i=>$semesterModel) { 
                                        $applicantGrade = \backend\models\ApplicantGrade::find()
                                            ->where(['applicant_id'=>$applicant->id,'course_id'=>$courseModel->id,'semester_id'=>$semesterModel->id])
                                            ->one();
                                        
                                        $grade = (!empty($applicantGrade->grade)) ? Yii::$app->formatter->asDecimal($applicantGrade->grade) : '-';
                                ?>
                                        <td style="text-align:center"><?= $grade; ?></td>
                                <?php 
                                    }                        
                                ?>     
                            </tr>        
                    <?php }  ?>                 
                </tbody>
            </table>      
        </div>
    </div>
<?php }
    else{
?>
        <hr class="devider devider-db">
        <div class="tag-box tag-box-v3">
            <p>Data Nilai Belum Diisi</p>
        </div>
<?php
    }
?>
    
    
<?php if(!empty($applicantFather)){ ?>    
    <hr class="devider devider-db">

    <?= $this->render('family', [

        'model'                 => $applicantFather,
        'familyTypeList'        => $familyTypeList,
        'religionList'          => $religionList,
        'educationalStageList'  => $educationalStageList,
        'occupationList'        => $occupationList,
        'incomeList'            => $incomeList,
        'citizenshipList'       => $citizenshipList,

        'editMode'              => $editMode
    ]) 
    ?>
<?php }
    else{
?>
        <hr class="devider devider-db">
        <div class="tag-box tag-box-v3">
            <p>Data Ayah Belum Diisi</p>
        </div>
<?php
    }
?>

    
<?php if(!empty($applicantMother)){ ?>        
    <hr class="devider devider-db">

    <?= $this->render('family', [

        'model'                 => $applicantMother,
        'familyTypeList'        => $familyTypeList,
        'religionList'          => $religionList,
        'educationalStageList'  => $educationalStageList,
        'occupationList'        => $occupationList,
        'incomeList'            => $incomeList,
        'citizenshipList'       => $citizenshipList,

        'editMode'              => $editMode
    ]) 
    ?>
<?php }
    else{
?>
        <hr class="devider devider-db">
        <div class="tag-box tag-box-v3">
            <p>Data Ibu Belum Diisi</p>
        </div>
<?php
    }
?>
    
 
<?php if(!empty($applicantGuardian)){ ?>
    <hr class="devider devider-db">

    <?= $this->render('family', [

        'model'                 => $applicantGuardian,
        'familyTypeList'        => $familyTypeList,
        'religionList'          => $religionList,
        'educationalStageList'  => $educationalStageList,
        'occupationList'        => $occupationList,
        'incomeList'            => $incomeList,
        'citizenshipList'       => $citizenshipList,

        'editMode'              => $editMode
    ]) 
    ?>
<?php }
    else{
?>
        <hr class="devider devider-db">
        <div class="tag-box tag-box-v3">
            <p>Data Wali Belum Diisi</p>
        </div>
<?php
    }
?>

<hr class="devider devider-db">
<br>
<br>
<br>
<br>
<br>
<p>
    Dengan ini saya menyatakan bahwa data yang diisikan adalah benar. Jika di kemudian hari 
    ditemukan kesalahan, saya siap menerima segala konsekuensi yang diputuskan oleh pihak sekolah.
</p>

<!--Invoice Footer-->
<div class="row">
    <div class="col-xs-6 text-center">
        <div class="tag-box tag-box-v3 no-margin-bottom">
            <address class="no-margin-bottom">
                Mengetahui <br>
                Orang Tua / Wali <br>
                <br>
                <br>
                <br>
                <br>                
                (..................................................)
            </address>
        </div>
    </div>
    <div class="col-xs-6 text-center">
        <div class="tag-box tag-box-v3 no-margin-bottom">
            <address class="no-margin-bottom">
                .................................................., <?= Yii::$app->formatter->format(time(), 'date'); ?> <br>
                Calon Siswa
                <br>
                <br>
                <br>
                <br> 
                <br> 
                (<?=$applicant->title;?>)
            </address>
        </div>
    </div>
</div>

<br>

<button class="btn-u sm-margin-bottom-10" onclick="javascript:window.print();"><i class="fa fa-print"></i> Print</button>

<?php
    $this->title = 'Print '.$applicant->title;
?>