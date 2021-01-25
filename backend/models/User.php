<?php

namespace backend\models;

use \backend\models\base\User as BaseUser;
use backend\models\AccountPayable;
use backend\models\AccountReceivable;
use backend\models\Outlet;
use backend\models\Billing;
use backend\models\Receivable;
use backend\models\Service;

/**
 * This is the model class for table "tx_user".
 */
class User extends BaseUser
{
    public static function getName($_id){ 
        //https://www.yiiframework.com/doc/guide/2.0/en/caching-data
        //$db = Yii::$app->db;// or Category::getDb()
        $value = User::getDb()->cache(function () use ($_id) {
            $model = User::find()->where(['id' => $_id])->one();
            return $model->username;
        });       

       return $value;           
        
    }

    public static function countData($_userId,$_year,$_month, $_data){
        $monthPeriod = (strlen($_month) > 1) ?  $_month : '0'.$_month;
        $query='';
        
        switch ($_data) {
            case 1:
                $query  = AccountPayable::find();
                break;
            case 2:
                $query  = AccountReceivable::find();
                break;
            case 3:
                $query  = Outlet::find();
                break;
            case 4:
                $query  = Receivable::find();
                break;
            case 5:
                $query  = Service::find();
                break;            
        }        
        
        $query->select('month_period,created_by')
                ->where([
                    'created_by'=>$_userId,
                    'month_period'=>$monthPeriod.$_year
        ]);
        $queryCount = $query->asArray()->count();
        return (!empty($queryCount)) ? $queryCount: 0 ;          
    }
       
}
