<?php

namespace backend\controllers;

use Yii;
use yii\web\Controller;
use backend\models\Applicant;
use backend\models\Event;

/**
 * CategoryController implements the CRUD actions for Category model.
 */
class ChartApplicantController extends Controller
{
    
    public function actionGender()
    {
        ini_set('max_execution_time', 1200);//15 minutes

        $event              = Event::find()->where(['is_active'=>Event::IS_ACTIVE_ENABLED])->one();
        $datasetMale[]      = Applicant::countGender(Applicant::GENDER_STATUS_MALE,$event);
        $datasetFemale[]    = Applicant::countGender(Applicant::GENDER_STATUS_FEMALE,$event);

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

        $event                  = Event::find()->where(['is_active'=>Event::IS_ACTIVE_ENABLED])->one();
        $datasetBiological[]    = Applicant::countChildStatus(Applicant::CHILD_STATUS_BIOLOGICAL, $event);
        $datasetAdopted[]       = Applicant::countChildStatus(Applicant::CHILD_STATUS_ADOPTED, $event);
        $datasetStep[]          = Applicant::countChildStatus(Applicant::CHILD_STATUS_STEP, $event);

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

        $event                 = Event::find()->where(['is_active'=>Event::IS_ACTIVE_ENABLED])->one();
        $datasetUnconfirm[]    = Applicant::countApprovalStatus(Applicant::APPROVAL_STATUS_UNCONFIRM,$event);
        $datasetReject[]       = Applicant::countApprovalStatus(Applicant::APPROVAL_STATUS_REJECT,$event);
        $datasetApprove[]      = Applicant::countApprovalStatus(Applicant::APPROVAL_STATUS_APPROVE,$event);

        return $this->render(
            'view_approval_status',[
                'datasetUnconfirm' => $datasetUnconfirm,
                'datasetReject'    => $datasetReject,
                'datasetApprove'   => $datasetApprove
            ]
        );
    }    
}

