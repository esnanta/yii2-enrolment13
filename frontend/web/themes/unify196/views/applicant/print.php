<?php
use yii\helpers\Html;
use kartik\grid\GridView;
use yii\widgets\Pjax;

$width1 = '10px';
$width2 = '300px';
?>


<!--Invoice Header-->
<div class="row invoice-header">
    <div class="col-xs-3">
        <?= Html::img(str_replace('frontend', 'backend', $logoLeft->getImageUrl()), ['class'=>'img-responsive','style'=>'width:100px;height:100px'])?> 
    </div>
    <div class="col-xs-6 invoice-numb">
        #123456789 / 20, October 2013
        <span>Auiderer facilis consectetur</span>
    </div>
    <div class="col-xs-3 pull-right">
        <?= Html::img(str_replace('frontend', 'backend', $logoRight->getImageUrl()), ['class'=>'img-responsive','style'=>'width:100px;height:100px'])?> 
    </div> 
</div>

<hr class="devider devider-db">

<!--Invoice Detials-->
<div class="row invoice-info">
    <div class="col-xs-3">
        <div class="tag-box tag-box-v3">
            <?= Html::img(str_replace('frontend', 'backend', $applicant->getImageUrl()), ['class'=>'img-responsive','style'=>'width:140px;height:160px'])?> 
        </div>
    </div>
    <div class="col-xs-9">
        <div class="tag-box tag-box-v3">
            <h2>Nomor Registrasi : <?=$applicant->record_number;?> - <?=$applicant->title;?></h2>
            <ul class="list-unstyled">
                <li><strong>Bank Name:</strong> 123456789012</li>
                <li><strong>Account Number:</strong> 123456789012</li>
                <li><strong>SWIFT Code:</strong> 123DEMO45DEMO</li>
                <li><strong>V.A.T Reg #:</strong> 678DEMO45545</li>
            </ul>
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

<hr class="devider devider-db">

<?= $this->render('almamater', [

    'model'                 => $applicantAlmamater,
    'applicantList'         => $applicantList,
    'educationalStageList'  => $educationalStageList,
    'schoolStatusList'      => $schoolStatusList,

    'editMode'              => $editMode
]) 
?>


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
                            ?>
                                    <td style="text-align:center"><?=Yii::$app->formatter->asDecimal($applicantGrade->grade);?></td>
                            <?php 
                                }                        
                            ?>     
                        </tr>        
                <?php }  ?>                 
            </tbody>
        </table>      
    </div>
</div>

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

<!--Invoice Footer-->
<div class="row">
    <div class="col-xs-6">
        <div class="tag-box tag-box-v3 no-margin-bottom">
            <address class="no-margin-bottom">
                25, Lorem Lis Street, Orange <br>
                California, US <br>
                Phone: 800 123 3456 <br>
                Fax: 800 123 3456 <br>
                Email: <a href="mailto:info@example.com">info@example.com</a>
            </address>
        </div>
    </div>
    <div class="col-xs-6 text-right">
        <ul class="list-unstyled invoice-total-info">
            <li><strong>Sub - Total Amount:</strong> $109365</li>
            <li><strong>Discount:</strong> 14.8%</li>
            <li><strong>VAT ($6):</strong> $8371</li>
            <li><strong>Grand Total:</strong> $101486</li>
        </ul>
        <button class="btn-u sm-margin-bottom-10" onclick="javascript:window.print();"><i class="fa fa-print"></i> Print</button>
        <button class="btn-u">Submit The Invoice</button>
    </div>
</div>

<?php
    $this->title = 'Print '.$applicant->title;
?>