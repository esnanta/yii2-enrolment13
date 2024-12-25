<?php

namespace backend\controllers;

use backend\models\Event;
use Yii;
use yii\web\Controller;
use yii\helpers\ArrayHelper;

use backend\models\Applicant;
use backend\models\ApplicantAlmamater;
use backend\models\ApplicantFamily;

use common\models\ReportApplicant;
use common\helper\ReportCloud;

use Box\Spout\Writer\Common\Creator\WriterEntityFactory;



/**
 * CategoryController implements the CRUD actions for Category model.
 */
class ReportController extends Controller
{

    public function actionApplicant()
    {

        $event = Event::find('id')
            ->where(['is_active'=>Event::IS_ACTIVE_ENABLED])
            ->one();

        $model              = new ReportApplicant;
        $dataListAsc        = ArrayHelper::map(Applicant::find()
            ->where(['event_id'=>$event->id])
            ->orderBy(['record_number'=>SORT_ASC])->asArray()->all(), 'record_number','record_number');
        //$dataListDesc       = ArrayHelper::map(Applicant::find()->orderBy(['record_number'=>SORT_DESC])->asArray()->all(), 'record_number','record_number');

        $finalStatusList    = Applicant::getArrayFinalStatus();
        $approvalStatusList = Applicant::getArrayApprovalStatus();
        $genderStatusList   = Applicant::getArrayGenderStatus();

        $dataEachLimit      = Yii::$app->params['Data_Each_Limit'];

        $lookupTypeFather   = ApplicantFamily::FAMILY_TYPE_FATHER;
        $lookupTypeMother   = ApplicantFamily::FAMILY_TYPE_MOTHER;
        $lookupTypeGuardian = ApplicantFamily::FAMILY_TYPE_GUARDIAN;

        if ($model->load(Yii::$app->request->post())) {

            $formatter      = \Yii::$app->formatter;
            $filename       = 'APPLICANT '.Yii::$app->formatter->asDate(time(),'dd-MM-yy');
            $query          = Applicant::find()
                                ->where(['event_id'=>$event->id])
                                ->andWhere(['between', 'record_number', $model->data_first, $model->data_last])
                                ->andWhere(['<>','title','']);

            if(!empty($model->final_status)){
                $query->andWhere(['final_status'=>$model->final_status]);
            }

            if(!empty($model->approval_status)){
                $query->andWhere(['approval_status'=>$model->approval_status]);
            }

            if(!empty($model->gender_status)){
                $query->andWhere(['gender_status'=>$model->gender_status]);
            }

            $countRecords   = $query->count();

            $headerStyle    = ReportCloud::getHeaderStyle();
            $rowStyle       = ReportCloud::getRowStyle();

            $writer = ReportCloud::getWriterFactory();
            $writer->openToBrowser($filename.ReportCloud::getFileExtension());
            $writer->getCurrentSheet();
            $writer->setDefaultRowStyle($rowStyle);

            $rowEmpty           = WriterEntityFactory::createRowFromArray(['']);
            $rowTitle           = WriterEntityFactory::createRowFromArray(['PSB 2023-2024']);
            $rowTanggalPrint    = WriterEntityFactory::createRowFromArray(['Tanggal Print '.Yii::$app->formatter->asDate(time(),'dd/MM/yy HH:mm:ss')]);
            $writer->addRows([$rowTitle,$rowTanggalPrint,$rowEmpty]);

            $rowTotalRecords    = WriterEntityFactory::createRowFromArray(['Total Records','',$formatter->asDecimal($countRecords)]);
            $writer->addRows([$rowTotalRecords,$rowEmpty]);

            $rowTableHeader     = WriterEntityFactory::createRowFromArray([
                /*00*/'No',
                /*01-09*/'No Peserta', 'Issued', 'Nama', 'Tempat Lahir','Tgl Lahir','Panggilan','No KK','NIK', 'No Akte','JK','Alamat', 'Telpon', 'Email',
                /*10-17*/'Asal SD','NPSN SD', 'NISN SD', 'NIS SD', 'Tingkat SD', 'Status SD','Lama SD','Telpon SD',
                /*10-17*/'Asal SMP','NPSN SMP', 'NISN SMP', 'NIS SMP', 'Tingkat SMP', 'Status SMP','Lama SMP','Telpon SMP',
                /*18-22*/'Nama Ayah', 'Telpon Ayah', 'Pendidikan', 'Pekerjaan', 'Pendapatan',
                /*23-27*/'Nama Ibu', 'Telpon Ibu', 'Pendidikan', 'Pekerjaan', 'Pendapatan',
                /*28-32*/'Nama Wali', 'Telpon Wali', 'Pendidikan', 'Pekerjaan', 'Pendapatan',
                /*33-38*/'Darah', 'Tinggi', 'Berat', 'Lingkar Kepala','Anak Ke','Jumlah Saudara','Jumlah Tanggungan',
                /*39-43*/'Rata-rata', 'Finalisasi', 'Tgl Finalisasi', 'Approval','Tgl Approval',

            ], $headerStyle);

            $writer->addRows([$rowTableHeader]);

            $plunck_data = [];
            foreach ($query->each($dataEachLimit) as $i => $recordModel) {

                $address    = $recordModel->address_street.', '.$recordModel->address_village.', '
                                .$recordModel->address_sub_district.', '.$recordModel->address_city.', '.$recordModel->address_province;

                //SD
                $applicantAlmamater1 = ApplicantAlmamater::find()->where(['applicant_id'=>$recordModel->id,'educational_stage_id'=>3])->one();
                //SMP
                $applicantAlmamater2 = ApplicantAlmamater::find()->where(['applicant_id'=>$recordModel->id,'educational_stage_id'=>4])->one();
                $applicantFather    = ApplicantFamily::find()->where(['applicant_id'=>$recordModel->id,'family_type'=>$lookupTypeFather])->one();
                $applicantMother    = ApplicantFamily::find()->where(['applicant_id'=>$recordModel->id,'family_type'=>$lookupTypeMother])->one();
                $applicantGuardian  = ApplicantFamily::find()->where(['applicant_id'=>$recordModel->id,'family_type'=>$lookupTypeGuardian])->one();

                $cellValues = [
                    ($i+1),
                    $recordModel->record_number,
                    Yii::$app->formatter->format($recordModel->created_at, 'date'),
                    $recordModel->title,
                    $recordModel->birth_place,
                    Yii::$app->formatter->format($recordModel->date_birth,'date'),
                    $recordModel->nick_name,
                    $recordModel->family_card_number,
                    $recordModel->identity_number,
                    $recordModel->birth_certificate_number,
                    strip_tags($recordModel->getOneGenderStatus($recordModel->gender_status)),
                    $address,
                    $recordModel->phone_number,
                    $recordModel->user->email,
                    ////////////////////////////////////////////////////////////////
                    (!empty($applicantAlmamater1->title)) ? $applicantAlmamater1->title : '-' ,
                    (!empty($applicantAlmamater1->national_school_principal_number)) ? $applicantAlmamater1->national_school_principal_number : '-',
                    (!empty($applicantAlmamater1->national_registration_number)) ? $applicantAlmamater1->national_registration_number : '-',
                    (!empty($applicantAlmamater1->school_registration_number)) ? $applicantAlmamater1->school_registration_number : '-',
                    (!empty($applicantAlmamater1->educational_stage_id)) ? $applicantAlmamater1->educationalStage->title : '-' ,
                    strip_tags($applicantAlmamater1->getOneSchoolStatus($applicantAlmamater1->school_status)),
                    $applicantAlmamater1->study_time_length,
                    $applicantAlmamater1->phone_number,
                    
                    (!empty($applicantAlmamater2->title)) ? $applicantAlmamater2->title : '-' ,
                    (!empty($applicantAlmamater2->national_school_principal_number)) ? $applicantAlmamater2->national_school_principal_number : '-',
                    (!empty($applicantAlmamater2->national_registration_number)) ? $applicantAlmamater2->national_registration_number : '-',
                    (!empty($applicantAlmamater2->school_registration_number)) ? $applicantAlmamater2->school_registration_number : '-',
                    (!empty($applicantAlmamater2->educational_stage_id)) ? $applicantAlmamater2->educationalStage->title : '-' ,
                    strip_tags($applicantAlmamater2->getOneSchoolStatus($applicantAlmamater2->school_status)),
                    $applicantAlmamater2->study_time_length,
                    $applicantAlmamater2->phone_number,
                    
                    ////////////////////////////////////////////////////////////////
                    (!empty($applicantFather->title)) ? $applicantFather->title : '-',
                    (!empty($applicantFather->phone_number)) ? $applicantFather->phone_number : '-',
                    (!empty($applicantFather->educational_stage_id)) ? $applicantFather->educationalStage->title :'-',
                    (!empty($applicantFather->occupation_id)) ? $applicantFather->occupation->title : '-',
                    (!empty($applicantFather->income_id)) ? $applicantFather->income->title : '-',
                    ////////////////////////////////////////////////////////////////
                    (!empty($applicantMother->title)) ? $applicantMother->title : '-',
                    (!empty($applicantMother->phone_number)) ? $applicantMother->phone_number : '-',
                    (!empty($applicantMother->educational_stage_id)) ? $applicantMother->educationalStage->title : '-',
                    (!empty($applicantMother->occupation_id)) ? $applicantMother->occupation->title : '-',
                    (!empty($applicantMother->income_id)) ? $applicantMother->income->title : '-',
                    ////////////////////////////////////////////////////////////////
                    (!empty($applicantGuardian->title)) ? $applicantGuardian->title : '-',
                    (!empty($applicantGuardian->phone_number)) ? $applicantGuardian->phone_number : '-',
                    (!empty($applicantGuardian->educational_stage_id)) ? $applicantGuardian->educationalStage->title : '-',
                    (!empty($applicantGuardian->occupation_id)) ? $applicantGuardian->occupation->title : '-',
                    (!empty($applicantGuardian->income_id)) ? $applicantGuardian->income->title : '-',
                    ////////////////////////////////////////////////////////////////
                    (!empty($recordModel->blood_type)) ? strip_tags($recordModel->getOneBloodType($recordModel->blood_type)) : '-',
                    (!empty($recordModel->height)) ? $recordModel->height : '-',
                    (!empty($recordModel->weight)) ? $recordModel->weight : '-',
                    (!empty($recordModel->head_circle)) ? $recordModel->head_circle : '-',
                    (!empty($recordModel->birth_order)) ? $recordModel->birth_order : '-',
                    (!empty($recordModel->number_of_sibling)) ? $recordModel->number_of_sibling : '-',
                    (!empty($recordModel->number_of_dependent)) ? $recordModel->number_of_dependent : '-',
                    ////////////////////////////////////////////////////////////////
                    $recordModel->sumAverage(),
                    strip_tags($recordModel->getOneFinalStatus($recordModel->final_status)),
                    (!empty($recordModel->date_final)) ? Yii::$app->formatter->format($recordModel->date_final, 'date') : '-',
                    strip_tags($recordModel->getOneApprovalStatus($recordModel->approval_status)),
                    (!empty($recordModel->date_approval)) ? Yii::$app->formatter->format($recordModel->date_approval, 'date') : '-',

                ];

                $rowDetailCell  = WriterEntityFactory::createRowFromArray($cellValues);
                $plunck_data[]  = $rowDetailCell;

            }


            $writer->addRows($plunck_data);
            $writer->addRows([$rowEmpty]);
            $writer->close();

        }
        else {
            return $this->render('_form_applicant', [
                'model'                 => $model,
                'dataListAsc'           => $dataListAsc,
                'dataListDesc'          => $dataListAsc,
                'finalStatusList'       => $finalStatusList,
                'approvalStatusList'    => $approvalStatusList,
                'genderStatusList'      => $genderStatusList,
            ]);
        }

    }


}

