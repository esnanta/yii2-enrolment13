<?php

namespace backend\controllers;

use Yii;
use yii\web\Controller;
use backend\models\Applicant;
use common\models\ChartYearly;

/**
 * CategoryController implements the CRUD actions for Category model.
 */
class ChartApplicantController extends Controller
{

    private $yearMonthList=[
        '2019-03'=>'Mar 2019',
        '2021-02'=>'Feb 2021',
        '2021-03'=>'Mar 2021',
    ];

    private $dayList =[
        '01','02','03',
        '04','05','06',
        '07','08','09',
        '10','11','12',
    ];

    public function actionFinal()
    {
        ini_set('max_execution_time', 1200);//15 minutes

        $model              = new ChartYearly;
        $currYearMonth      = date('Y',time()).'-'.date('m',time());
        $model->option_year = $currYearMonth;

        $dataset            = [];
        $datasetFinal       = [];

        if ($model->load(Yii::$app->request->post())) {
            foreach($this->dayList as $i => $day){
                $dataset[]      = Applicant::countDaily($model->option_year, $day);
                $datasetFinal[] = Applicant::countFinal($model->option_year, $day);
            }
        }
        else{
            foreach($this->dayList as $i => $day){
                $dataset[]      = Applicant::countDaily($currYearMonth, $day);
                $datasetFinal[] = Applicant::countFinal($currYearMonth, $day);
            }
        }

        return $this->render(
            'view_daily',[
                'model'=>$model,
                'dayList'=>$this->dayList,
                'yearMonthList'=>$this->yearMonthList,
                'dataset'=>$dataset,
                'datasetFinal'=>$datasetFinal
            ]
        );
    }

    public function actionGender()
    {
        ini_set('max_execution_time', 1200);//15 minutes

        $datasetMale[]      = Applicant::countGender(Applicant::GENDER_STATUS_MALE);
        $datasetFemale[]    = Applicant::countGender(Applicant::GENDER_STATUS_FEMALE);

        return $this->render(
            'view_gender',[
                'datasetMale'=>$datasetMale,
                'datasetFemale'=>$datasetFemale
            ]
        );
    }

    public function actionChildStatus()
    {
        ini_set('max_execution_time', 1200);//15 minutes

        $datasetBiological[]    = Applicant::countChildStatus(Applicant::CHILD_STATUS_BIOLOGICAL);
        $datasetAdopted[]       = Applicant::countChildStatus(Applicant::CHILD_STATUS_ADOPTED);
        $datasetStep[]          = Applicant::countChildStatus(Applicant::CHILD_STATUS_STEP);

        return $this->render(
            'view_child_status',[
                'datasetBiological' => $datasetBiological,
                'datasetAdopted'    => $datasetAdopted,
                'datasetStep'       => $datasetStep
            ]
        );
    }
    
    public function actionApprovalStatus()
    {
        ini_set('max_execution_time', 1200);//15 minutes

        $datasetUnconfirm[]    = Applicant::countApprovalStatus(Applicant::APPROVAL_STATUS_UNCONFIRM);
        $datasetReject[]       = Applicant::countApprovalStatus(Applicant::APPROVAL_STATUS_REJECT);
        $datasetApprove[]      = Applicant::countApprovalStatus(Applicant::APPROVAL_STATUS_APPROVE);

        return $this->render(
            'view_approval_status',[
                'datasetUnconfirm' => $datasetUnconfirm,
                'datasetReject'    => $datasetReject,
                'datasetApprove'   => $datasetApprove
            ]
        );
    }    
}

