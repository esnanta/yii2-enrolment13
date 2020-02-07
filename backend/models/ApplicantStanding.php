<?php

namespace backend\models;

use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

use backend\models\base\ApplicantStanding as BaseApplicantStanding;


/**
 * This is the model class for table "tx_applicant_standing".
 */
class ApplicantStanding extends BaseApplicantStanding
{
    const FINAL_STATUS_NO               = 1;    
    const FINAL_STATUS_YES              = 2;    
    
    const APPROVAL_STATUS_UNCONFIRM     = 1; 
    const APPROVAL_STATUS_REJECT        = 2;    
    const APPROVAL_STATUS_APPROVE       = 3;      
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return array_replace_recursive(parent::rules(),
	    [
            [['applicant_id', 'final_status', 'date_final', 'approval_status', 'date_approval', 'create_time', 'update_time', 'create_by', 'update_by', 'verlock'], 'integer'],
            [['description'], 'string'],
            [['title'], 'string', 'max' => 100],
            [['verlock'], 'default', 'value' => '0'],
            [['verlock'], 'mootensai\components\OptimisticLockValidator']
        ]);
    }
	
    public function beforeSave($insert) {
        if (!parent::beforeSave($insert)) {
            return false;
        }

        if ($this->isNewRecord) {
            $this->final_status = self::FINAL_STATUS_NO;
            $this->approval_status = self::APPROVAL_STATUS_UNCONFIRM;
        }
        
        //ATUR HURUF BESAR DI AWAL KATA-KATA
        $this->title                    = ucwords($this->title);
        
        return true;
    }    
    
    public static function getArrayFinalStatus()
    {
        return [
            //MASTER
            self::FINAL_STATUS_NO       => 'Belum',
            self::FINAL_STATUS_YES      => 'Sudah',
        ];
    }

    public static function getOneFinalStatus($_module = null)
    {
        if($_module)
        {
            $arrayModule = self::getArrayFinalStatus();
            $returnValue = 'NULL';
            
            switch ($_module) {
                case ($_module == self::FINAL_STATUS_NO):
                    $returnValue = '<span class="label label-danger">'.$arrayModule[$_module].'</span>';
                    break; 
                case ($_module == self::FINAL_STATUS_YES):
                    $returnValue = '<span class="label label-success">'.$arrayModule[$_module].'</span>';
                    break;                            
                default:
                    $returnValue = '<span class="label label-default">'.$arrayModule[$_module].'</span>';                
            }
            
            return $returnValue;
            
        }
        else
            return;
    }

    public static function getArrayApprovalStatus()
    {
        return [
            //MASTER
            self::APPROVAL_STATUS_UNCONFIRM     => 'Menunggu',
            self::APPROVAL_STATUS_REJECT        => 'Ditolak',
            self::APPROVAL_STATUS_APPROVE       => 'Disetujui',
        ];
    }

    public static function getOneApprovalStatus($_module = null)
    {
        if($_module)
        {
            $arrayModule = self::getArrayApprovalStatus();
            $returnValue = 'NULL';
            
            switch ($_module) {
                case ($_module == self::APPROVAL_STATUS_UNCONFIRM):
                    $returnValue = '<span class="label label-warning">'.$arrayModule[$_module].'</span>';
                    break;                 
                case ($_module == self::APPROVAL_STATUS_REJECT):
                    $returnValue = '<span class="label label-danger">'.$arrayModule[$_module].'</span>';
                    break; 
                case ($_module == self::APPROVAL_STATUS_APPROVE):
                    $returnValue = '<span class="label label-success">'.$arrayModule[$_module].'</span>';
                    break;                            
                default:
                    $returnValue = '<span class="label label-default">'.$arrayModule[$_module].'</span>';                
            }
            
            return $returnValue;            
        }
        else
            return;
    }    

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id'                => 'ID',
            'applicant_id'      => Yii::$app->params['Attribute_Applicant'],
            'title'             => Yii::$app->params['Attribute_Title'],
            'final_status'      => Yii::$app->params['Attribute_FinalStatus'],
            'date_final'        => Yii::$app->params['Attribute_DateFinal'],
            'approval_status'   => Yii::$app->params['Attribute_ApprovalStatus'],
            'date_approval'     => Yii::$app->params['Attribute_DateApproval'],
            'description'       => Yii::$app->params['Attribute_Description'],
            'create_time'       => Yii::$app->params['Attribute_CreateTime'],
            'update_time'       => Yii::$app->params['Attribute_UpdateTime'],
            'create_by'         => Yii::$app->params['Attribute_CreateBy'],
            'update_by'         => Yii::$app->params['Attribute_UpdateBy'],
            'verlock'           => 'Verlock',
        ];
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
    
    
    public static function countFinal($yearMonth,$day){
   
        $dateFirst      = strtotime($yearMonth.'-'.$day.' 00:00:01');
        $dateLast       = strtotime($yearMonth.'-'.$day.' 23:59:59');        
        
        $query = ApplicantStanding::find()        
            ->where(['between', 'date_final',  $dateFirst, $dateLast])
            ->andWhere(['final_status'=>self::FINAL_STATUS_YES]);   

        $queryCount = $query->asArray()->count();
        return (!empty($queryCount)) ? $queryCount: 0 ;     
    }  
    
    public static function countGender($_genderStatus){

        $query = ApplicantStanding::find()        
            ->where(['gender_status'=>$_genderStatus])
            ->andWhere(['final_status'=>self::FINAL_STATUS_YES]);   
        $query->joinWith(['applicant']);

        $queryCount = $query->asArray()->count();
        return (!empty($queryCount)) ? $queryCount: 0 ;     
    }       
    
    public static function countChildStatus($_childStatus){

        $query = ApplicantStanding::find()        
            ->where(['child_status'=>$_childStatus])
            ->andWhere(['final_status'=>self::FINAL_STATUS_YES]);   
        $query->joinWith(['applicant']);

        $queryCount = $query->asArray()->count();
        return (!empty($queryCount)) ? $queryCount: 0 ;     
    }      
    
    public static function countSchoolStatus($_childStatus){

        $query = ApplicantStanding::find()        
            ->where(['child_status'=>$_childStatus])
            ->andWhere(['final_status'=>self::FINAL_STATUS_YES]);   
        $query->joinWith(['applicant']);

        $queryCount = $query->asArray()->count();
        return (!empty($queryCount)) ? $queryCount: 0 ;     
    }       
    
}
