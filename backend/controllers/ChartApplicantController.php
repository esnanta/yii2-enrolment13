<?php

namespace backend\controllers;

use Yii;
use yii\web\Controller;
use yii\helpers\ArrayHelper; 
use backend\models\Blog;
use backend\models\Applicant;
use backend\models\ApplicantStanding;
use common\models\ChartYearly;


/**
 * CategoryController implements the CRUD actions for Category model.
 */
class ChartApplicantController extends Controller
{
    
    private $yearMonthList=[
        '2019-03'=>'Mar 2019',
        '2020-02'=>'Feb 2020',
        '2020-03'=>'Mar 2020',
    ];    
    
    private $dayList =[
        '01','02','03',
        '04','05','06',
        '07','08','09',
        '10','11','12',
    ];    
    
    public function actionDaily()
    {
        ini_set('max_execution_time', 1200);//15 minutes

        $model              = new ChartYearly;
        $currYearMonth      = date('Y',time()).'-'.date('m',time());
        $model->option_year = $currYearMonth;
       
        $dataset            = [];
        $datasetFinal       = [];
        
        if ($model->load(Yii::$app->request->post())) {
            foreach($this->dayList as $i => $day){
                $dataset[] = Applicant::countDaily($model->option_year, $day);
                $datasetFinal[] = ApplicantStanding::countDaily($model->option_year, $day);
            }                      
        }
        else{
            foreach($this->dayList as $i => $day){
                $dataset[] = Applicant::countDaily($currYearMonth, $day);
                $datasetFinal[] = ApplicantStanding::countDaily($model->option_year, $day);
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
    

}

