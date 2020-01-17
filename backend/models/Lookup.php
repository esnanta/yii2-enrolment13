<?php

namespace backend\models;

use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

use \backend\models\base\Lookup as BaseLookup;

/**
 * This is the model class for table "tx_lookup".
 */
class Lookup extends BaseLookup
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['sequence', 'editable', 'create_time', 'update_time', 'create_by', 'update_by', 'verlock'], 'integer'],
            [['description'], 'string'],
            [['title'], 'string', 'max' => 50],
            [['token'], 'string', 'max' => 5],
            [['category'], 'string', 'max' => 30],
            [['token'], 'unique'],
            [['verlock'], 'default', 'value' => '0'],
            [['verlock'], 'mootensai\components\OptimisticLockValidator']   
        ];          
    }
	
   public static function getId($_token) 
   { 
        //https://www.yiiframework.com/doc/guide/2.0/en/caching-data
        //$db = Yii::$app->db;// or Category::getDb()
        $value = Lookup::getDb()->cache(function () use ($_token) {
            $model = Lookup::find()->where(['token' => $_token])->one();
            return $model->id;
        });       

       return $value; 
   }       
   
   public static function getIdByToken($_token) 
   { 
        //https://www.yiiframework.com/doc/guide/2.0/en/caching-data
        //$db = Yii::$app->db;// or Category::getDb()
        $value = Lookup::getDb()->cache(function () use ($_token) {
            $model = Lookup::find()->where(['token' => $_token])->one();
            return $model->id;
        });       

       return $value; 
   }        
   
   public function getLabel(){
       $returnValue = '<span class="label label-default">'.$this->title.'</span>';
       $value = $this->token;
       
        switch ($value) {
            
            ////////////////////////////////////////////////////////////////////
            
            case ($value == Yii::$app->params['LookupToken_YES']):
                $returnValue = '<span class="label label-success">'.$this->title.'</span>';
                break;

            case ($value == Yii::$app->params['LookupToken_NO']):
                $returnValue = '<span class="label label-danger">'.$this->title.'</span>';
                break;
            
            ////////////////////////////////////////////////////////////////////

            case ($value == Yii::$app->params['LookupToken_Private']):
                $returnValue = '<span class="label label-danger">'.$this->title.'</span>';
                break;

            case ($value == Yii::$app->params['LookupToken_Public']):
                $returnValue = '<span class="label label-success">'.$this->title.'</span>';
                break;
            
            ////////////////////////////////////////////////////////////////////            
            
            case ($value == Yii::$app->params['LookupToken_Draft']):
                $returnValue = '<span class="label label-default">'.$this->title.'</span>';
                break;

            case ($value == Yii::$app->params['LookupToken_Publish']):
                $returnValue = '<span class="label label-primary">'.$this->title.'</span>';
                break;
            
            ////////////////////////////////////////////////////////////////////            
            default:
                return $returnValue;
        }       
       return $returnValue;
   }   

    public function behaviors() {
        return [
            [
                'class' => BlameableBehavior::className(),
                'createdByAttribute' => 'create_by',
                'updatedByAttribute' => 'update_by',
            ],
            'timestamp' => [
                'class' => TimestampBehavior::className(),
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_INSERT => ['create_time', 'update_time'],
                    ActiveRecord::EVENT_BEFORE_UPDATE => ['update_time'],
                ],
            ],
        ];
    }    
}
