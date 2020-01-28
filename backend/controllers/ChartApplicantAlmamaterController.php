<?php

namespace backend\controllers;

use Yii;
use yii\web\Controller;
use backend\models\ApplicantAlmamater;

/**
 * CategoryController implements the CRUD actions for Category model.
 */
class ChartApplicantAlmamaterController extends Controller
{

    public function actionSchoolStatus()
    {
        ini_set('max_execution_time', 1200);//15 minutes

        $datasetNational[]          = ApplicantAlmamater::countSchoolStatus(ApplicantAlmamater::SCHOOL_STATUS_NATIONAL);
        $datasetPrivate[]           = ApplicantAlmamater::countSchoolStatus(ApplicantAlmamater::SCHOOL_STATUS_PRIVATE);
        $datasetReligiousNational[] = ApplicantAlmamater::countSchoolStatus(ApplicantAlmamater::SCHOOL_STATUS_RELIGIOUS_NATIONAL);
        $datasetReligiousPrivate[]  = ApplicantAlmamater::countSchoolStatus(ApplicantAlmamater::SCHOOL_STATUS_RELIGIOUS_PRIVATE);

        return $this->render(
            'view_applicant_almamater',[
                'datasetNational'           => $datasetNational,
                'datasetPrivate'            => $datasetPrivate,
                'datasetReligiousNational'  => $datasetReligiousNational,
                'datasetReligiousPrivate'   => $datasetReligiousPrivate,
            ]
        );
    }

}

