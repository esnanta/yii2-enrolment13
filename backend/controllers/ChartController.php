<?php

namespace backend\controllers;

use Yii;
use yii\web\Controller;
use yii\helpers\ArrayHelper; 
use backend\models\Blog;
use common\models\ChartYearly;


/**
 * CategoryController implements the CRUD actions for Category model.
 */
class ChartController extends Controller
{
    
    private $yearList=[
        '2011'=>'2011','2012'=>'2012','2013'=>'2013','2014'=>'2014','2015'=>'2015',
        '2016'=>'2016','2017'=>'2017','2018'=>'2018','2019'=>'2019','2020'=>'2020',
    ];    
    
    private $monthList =[
                'januari','februari','maret', 
                'april','mei','juni', 
                'juli','agustus','september', 
                'oktober','november', 'desember',          
    ];
    
    public function actionBlogYearly()
    {
        ini_set('max_execution_time', 1200);//15 minutes

        $model      = new ChartYearly;
        $currYear   = date('Y',time());
        
        $model->option_year = $currYear;
        
        $blogs   = Blog::find()->where([
            'month_period'      => null
        ])
        ->limit(20);        
        
        foreach ($blogs->each(5) as $blogModel) {
            $blogModel->save();
        }
        
        $dataset = [];
        
        if ($model->load(Yii::$app->request->post())) {
            for($i=1;$i<=12;$i++){
                $dataset[] = Blog::countByMonthPeriod($model->option_year, $i);
            }            
        }
        else{
            
            for($i=1;$i<=12;$i++){
                $dataset[] = Blog::countByMonthPeriod($currYear, $i);
            }              
        }
        
        return $this->render(
            'new_customer_yearly',[
                'model'=>$model,
                'monthList'=>$this->monthList,
                'yearList'=>$this->yearList,
                'dataset'=>$dataset
            ]
        );        

    } 
      
}

