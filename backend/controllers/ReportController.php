<?php

namespace backend\controllers;

use Yii;
use yii\web\Controller;
use yii\helpers\ArrayHelper; 
use common\models\ReportApplicant;

use backend\models\Applicant;
use backend\models\ApplicantAlmamater;
use backend\models\ApplicantFamily;
use backend\models\Lookup;

use Box\Spout\Common\Type;
use Box\Spout\Writer\Style\Border;
use Box\Spout\Writer\Style\BorderBuilder;
use Box\Spout\Writer\Style\Color;
use Box\Spout\Writer\Style\StyleBuilder;
use Box\Spout\Writer\WriterFactory;



/**
 * CategoryController implements the CRUD actions for Category model.
 */
class ReportController extends Controller
{

    private function getBorderStyle(){
        $border = (new BorderBuilder())
            ->setBorderTop(Color::BLACK, Border::WIDTH_THICK, Border::STYLE_NONE)
            ->setBorderBottom(Color::BLACK, Border::WIDTH_THICK, Border::STYLE_NONE)
            ->setBorderLeft(Color::BLACK, Border::WIDTH_THICK, Border::STYLE_NONE)
            ->setBorderRight(Color::BLACK, Border::WIDTH_THICK, Border::STYLE_NONE)
            ->build();

        return $border;
    }
    
    private function getHeaderStyle(){
        $border = $this->getBorderStyle();
        $headerStyle = (new StyleBuilder())
            ->setBackgroundColor(Color::LIGHT_BLUE)
            ->setBorder($border)
            ->setShouldWrapText(false)
            ->build();

        return $headerStyle;
    }
    
    private function getRowStyle(){
        $border = $this->getBorderStyle();
        $rowStyle = (new StyleBuilder())
            ->setBorder($border)
            ->setShouldWrapText(false)
            ->build();   

        return $rowStyle;
    }    
    
    public function actionApplicant()
    {

        $model              = new ReportApplicant;
        $dataListAsc        = ArrayHelper::map(Applicant::find()->orderBy(['record_number'=>SORT_ASC])->limit(1)->asArray()->all(), 'record_number','record_number');
        $dataListDesc       = ArrayHelper::map(Applicant::find()->orderBy(['record_number'=>SORT_DESC])->limit(1)->asArray()->all(), 'record_number','record_number');
       
        $dataEachLimit      = Yii::$app->params['Data_Each_Limit'];
        
        $cache              = Yii::$app->cache;
        $cacheTitle         = Yii::$app->params['Cache_Title'];   
        $cacheToken         = Yii::$app->params['Cache_Token'];
        $cacheEducation     = Yii::$app->params['Cache_Education'];
        $cacheOccupation    = Yii::$app->params['Cache_Occupation'];
        $cacheIncome        = Yii::$app->params['Cache_Income'];
      
        $lookupTokenYes     = $cache->getOrSet($cacheToken.Yii::$app->params['LookupToken_YES'], function () {
                                return Lookup::getId(Yii::$app->params['LookupToken_YES']);
                            });  
                                    
        $lookupTypeFather   = $cache->getOrSet($cacheToken.Yii::$app->params['LookupToken_FamilyFather'], function () {
                                return Lookup::getId(Yii::$app->params['LookupToken_FamilyFather']);
                            }); 
                            
        $lookupTypeMother   = $cache->getOrSet($cacheToken.Yii::$app->params['LookupToken_FamilyMother'], function () {
                                return Lookup::getId(Yii::$app->params['LookupToken_FamilyMother']);
                            }); 
                            
        $lookupTypeGuardian = $cache->getOrSet($cacheToken.Yii::$app->params['LookupToken_FamilyGuardian'], function () {
                                return Lookup::getId(Yii::$app->params['LookupToken_FamilyGuardian']);
                            });                             
                        
                            

        if ($model->load(Yii::$app->request->post())) {
            
            $formatter      = \Yii::$app->formatter;
            $filename       = 'APPLICANT '.Yii::$app->formatter->asDate(time(),'dd-MM-yy');            
            $query          = Applicant::find()->where(['between', 'record_number', $model->data_first, $model->data_last])
                                ->andWhere(['<>','title','']);
                    
            $countRecords   = $query->count(); 
            
            $headerStyle    = $this->getHeaderStyle(); 
            $rowStyle       = $this->getRowStyle();             
            

            $writer = WriterFactory::create(Type::XLSX);
            $writer->openToBrowser($filename.'.xlsx');
            
            $writer->addRowWithStyle(['APPLICANT'],$rowStyle);
            $writer->addRow(['']);            
            
            $writer->addRowWithStyle(['Total Records','',$formatter->asDecimal($countRecords)],$rowStyle);
            $writer->addRow(['']);  
            
            $writer->addRowWithStyle([
                /*00*/'No',
                /*01-08*/'No Daftar', 'Issued', 'Nama', 'NIK', 'JK','Alamat', 'Telpon', 'Email', 
                /*09-13*/'Asal Sekolah', 'NISN', 'NIS', 'Tingkat', 'Status',
                /*14-18*/'Nama Ayah', 'Telpon', 'Pendidikan', 'Pekerjaan', 'Pendapatan', 
                /*19-23*/'Nama Ibu', 'Telpon', 'Pendidikan', 'Pekerjaan', 'Pendapatan',
                /*24-28*/'Nama Wali', 'Telpon', 'Pendidikan', 'Pekerjaan', 'Pendapatan',
                /*29-31*/'Rata-rata', 'Finalisasi', 'Tgl Finalisasi'
            ],$headerStyle);
            

            $plunck_data = [];
            foreach ($query->each($dataEachLimit) as $i => $recordModel) {
                
                $address    = $recordModel->address_street.', '.$recordModel->address_village.', '
                                .$recordModel->address_sub_district.', '.$recordModel->address_city.', '.$recordModel->address_province;
                
                $row_data[0] = ($i+1);
                $row_data[1] = $recordModel->record_number;
                $row_data[2] = Yii::$app->formatter->format($recordModel->create_time, 'date');
                $row_data[3] = $recordModel->title;
                $row_data[4] = "'".$recordModel->identity_number;
                $row_data[5] = (!empty($recordModel->gender_status)) ? 
                                $cache->getOrSet($cacheTitle.$recordModel->gender_status, function () use ($recordModel) { 
                                        return $recordModel->genderStatus->title;
                                }) : '-';
                $row_data[6] = $address;
                $row_data[7] = "'".$recordModel->phone_number;
                $row_data[8] = $recordModel->user->email;
                
                ////////////////////////////////////////////////////////////////
                ////////////////////////////////////////////////////////////////
                ////////////////////////////////////////////////////////////////
                $applicantAlmamater = ApplicantAlmamater::find()->where(['applicant_id'=>$recordModel->id])->one();
                
                $row_data[9] = (!empty($applicantAlmamater->title)) ? $applicantAlmamater->title : '-' ;
                
                $row_data[10] = (!empty($applicantAlmamater->national_registration_number)) ? $applicantAlmamater->national_registration_number : '-' ; 
                $row_data[11] = (!empty($applicantAlmamater->school_registration_number)) ? $applicantAlmamater->school_registration_number : '-' ;  
                
                $row_data[12] = (!empty($applicantAlmamater->educational_stage_id)) ? 
                                $applicantAlmamater->educationalStage->title : '-' ;
                
                $row_data[13] = (!empty($applicantAlmamater->school_status)) ? 
                                $cache->getOrSet($cacheTitle.$applicantAlmamater->school_status, function () use ($applicantAlmamater) { 
                                        return $applicantAlmamater->schoolStatus->title;
                                }) : '-';                                
                
                
                ////////////////////////////////////////////////////////////////
                ////////////////////////////////////////////////////////////////
                ////////////////////////////////////////////////////////////////                                
                $applicantFather    = ApplicantFamily::find()->where(['applicant_id'=>$recordModel->id,'family_type'=>$lookupTypeFather])->one();
                /*14-18*///'Nama Ayah', 'Telpon', 'Pendidikan', 'Pekerjaan', 'Pendapatan',         
                $row_data[14] = (!empty($applicantFather->title)) ? $applicantFather->title : '-' ; 
                $row_data[15] = (!empty($applicantFather->phone_number)) ? "'".$applicantFather->phone_number : '-' ; 
                $row_data[16] = (!empty($applicantFather->educational_stage_id)) ?
                                $cache->getOrSet($cacheEducation.$applicantFather->educational_stage_id, function () use ($applicantFather) { 
                                        return $applicantFather->educationalStage->title;
                                }) : '-';
                $row_data[17] = (!empty($applicantFather->occupation_id)) ?
                                $cache->getOrSet($cacheOccupation.$applicantFather->occupation_id, function () use ($applicantFather) { 
                                        return $applicantFather->occupation->title;
                                }) : '-';
                $row_data[18] = (!empty($applicantFather->income_id)) ?
                                $cache->getOrSet($cacheIncome.$applicantFather->income_id, function () use ($applicantFather) { 
                                        return $applicantFather->income->title;
                                }) : '-';
                ////////////////////////////////////////////////////////////////
                ////////////////////////////////////////////////////////////////
                ////////////////////////////////////////////////////////////////   
                
                $applicantMother    = ApplicantFamily::find()->where(['applicant_id'=>$recordModel->id,'family_type'=>$lookupTypeMother])->one();
                /*19-23*///'Nama Ibu', 'Telpon', 'Pendidikan', 'Pekerjaan', 'Pendapatan',
                $row_data[19] = (!empty($applicantMother->title)) ? $applicantMother->title : '-' ; 
                $row_data[20] = (!empty($applicantMother->phone_number)) ? "'".$applicantMother->phone_number : '-' ; 
                $row_data[21] = (!empty($applicantMother->educational_stage_id)) ?
                                $cache->getOrSet($cacheEducation.$applicantMother->educational_stage_id, function () use ($applicantMother) { 
                                        return $applicantMother->educationalStage->title;
                                }) : '-';
                $row_data[22] = (!empty($applicantMother->occupation_id)) ?
                                $cache->getOrSet($cacheOccupation.$applicantMother->occupation_id, function () use ($applicantMother) { 
                                        return $applicantMother->occupation->title;
                                }) : '-';
                $row_data[23] = (!empty($applicantMother->income_id)) ?
                                $cache->getOrSet($cacheIncome.$applicantMother->income_id, function () use ($applicantMother) { 
                                        return $applicantMother->income->title;
                                }) : '-';             
                
                ////////////////////////////////////////////////////////////////
                ////////////////////////////////////////////////////////////////
                ////////////////////////////////////////////////////////////////
                $applicantGuardian  = ApplicantFamily::find()->where(['applicant_id'=>$recordModel->id,'family_type'=>$lookupTypeGuardian])->one();
                /*24-28*///'Nama Wali', 'Telpon', 'Pendidikan', 'Pekerjaan', 'Pendapatan',
                $row_data[24] = (!empty($applicantGuardian->title)) ? $applicantGuardian->title : '-' ; 
                $row_data[25] = (!empty($applicantGuardian->phone_number)) ? "'".$applicantGuardian->phone_number : '-' ; 
                $row_data[26] = (!empty($applicantGuardian->educational_stage_id)) ?
                                $cache->getOrSet($cacheEducation.$applicantGuardian->educational_stage_id, function () use ($applicantGuardian) { 
                                        return $applicantGuardian->educationalStage->title;
                                }) : '-';
                $row_data[27] = (!empty($applicantGuardian->occupation_id)) ?
                                $cache->getOrSet($cacheOccupation.$applicantGuardian->occupation_id, function () use ($applicantGuardian) { 
                                        return $applicantGuardian->occupation->title;
                                }) : '-';
                $row_data[28] = (!empty($applicantGuardian->income_id)) ?
                                $cache->getOrSet($cacheIncome.$applicantGuardian->income_id, function () use ($applicantGuardian) { 
                                        return $applicantGuardian->income->title;
                                }) : '-';             

                ////////////////////////////////////////////////////////////////
                ////////////////////////////////////////////////////////////////
                ////////////////////////////////////////////////////////////////  
                /*29-31*///'Rata-rata', 'Finalisasi', 'Tgl Finalisasi'
                $row_data[29] = $recordModel->sumAverage();
                $row_data[30] = ($recordModel->getFinalStatus() == $lookupTokenYes) ? 'Yes':'No';
                $row_data[31] = Yii::$app->formatter->format($recordModel->getDateFinal(), 'date');
                $plunck_data[] = $row_data;
            }

            $writer->addRowsWithStyle($plunck_data,$rowStyle);
            
            ob_end_clean();
            $writer->close();        
            
        } 
        else {
            return $this->render('_form_applicant', [
                'model' => $model,
                'dataListAsc'=>$dataListAsc,
                'dataListDesc'=>$dataListDesc,
            ]);
        }        
        
    }    

   
}

