<?php

namespace backend\models;

use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

use backend\models\base\ApplicantAlmamater as BaseApplicantAlmamater;
use common\helper\Helper as Helper;
/**
 * This is the model class for table "tx_applicant_almamater".
 */
class ApplicantAlmamater extends BaseApplicantAlmamater
{
    
    const SCHOOL_STATUS_NATIONAL            = 1; 
    const SCHOOL_STATUS_PRIVATE             = 2;     
    const SCHOOL_STATUS_RELIGIOUS_NATIONAL  = 3; 
    const SCHOOL_STATUS_RELIGIOUS_PRIVATE   = 4; 
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            
            //TAMBAHAN
            [['applicant_id'], 'required'],    
                
            [['applicant_id', 'educational_stage_id', 'school_status', 'date_graduation', 'create_time', 'update_time', 'create_by', 'update_by', 'verlock'], 'integer'],
            [['description'], 'string'],
            [['title', 'phone_number'], 'string', 'max' => 100],
            [['national_registration_number', 'school_registration_number'], 'string', 'max' => 20],
            [['study_time_length'], 'string', 'max' => 4],
            [['certificate_serial_number', 'examination_serial_number', 'examination_card_number'], 'string', 'max' => 15],
            [['verlock'], 'default', 'value' => '0'],
            [['verlock'], 'mootensai\components\OptimisticLockValidator']     
        ];   
    }
	
    public static function getArrayModule()
    {
        return [
            //MASTER
            self::SCHOOL_STATUS_NATIONAL            => 'Negeri',
            self::SCHOOL_STATUS_PRIVATE             => 'Swasta', 
            self::SCHOOL_STATUS_RELIGIOUS_NATIONAL  => 'MTsN',
            self::SCHOOL_STATUS_RELIGIOUS_PRIVATE   => 'MTsS',
        ];
    }    
    
    public static function getOneModule($_module = null)
    {
        if($_module)
        {
            $arrayModule = self::getArrayModule();
            $returnValue = 'NULL';
            
            switch ($_module) {
                case ($_module == self::SCHOOL_STATUS_NATIONAL):
                    $returnValue = '<span class="label label-primary">'.$arrayModule[$_module].'</span>';
                    break; 
                case ($_module == self::SCHOOL_STATUS_PRIVATE):
                    $returnValue = '<span class="label label-success">'.$arrayModule[$_module].'</span>';
                    break;   
                case ($_module == self::SCHOOL_STATUS_RELIGIOUS_NATIONAL):
                    $returnValue = '<span class="label label-info">'.$arrayModule[$_module].'</span>';
                    break; 
                case ($_module == self::SCHOOL_STATUS_RELIGIOUS_PRIVATE):
                    $returnValue = '<span class="label label-danger">'.$arrayModule[$_module].'</span>';
                    break;                 
                default:
                    $returnValue = '<span class="label label-default">'.$arrayModule[$_module].'</span>';                
            }
            
            return $returnValue;            
        }
        else
            return;
    }       
    
    public function beforeSave($insert) {
        if (!parent::beforeSave($insert)) {
            return false;
        }

        $this->date_graduation = Helper::setDateToNoon($this->date_graduation);
        
        //ATUR HURUF BESAR DI AWAL KATA-KATA
        $this->title    = ucwords($this->title);
        
        return true;
    }   
    
    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id'                            => 'ID',
            'applicant_id'                  => Yii::$app->params['Attribute_Applicant'],
            'title'                         => 'Nama Sekolah',
            'national_registration_number'  => Yii::$app->params['Attribute_NationalRegistrationNumber'],
            'school_registration_number'    => Yii::$app->params['Attribute_SchoolRegistrationNumber'],
            'educational_stage_id'          => Yii::$app->params['Attribute_EducationalStage'],
            'school_status'                 => Yii::$app->params['Attribute_Status'],
            'date_graduation'               => Yii::$app->params['Attribute_DateGraduation'],
            'phone_number'                  => Yii::$app->params['Attribute_PhoneNumber'].' (Kasek)',
            'study_time_length'             => Yii::$app->params['Attribute_StudyTimeLength'],
            'certificate_serial_number'     => Yii::$app->params['Attribute_CertificateSerialNumber'],
            'examination_serial_number'     => Yii::$app->params['Attribute_ExaminationSerialNumber'],
            'examination_card_number'       => Yii::$app->params['Attribute_ExaminationCardNumber'],
            'description'                   => Yii::$app->params['Attribute_Description'],
            'create_time'                   => Yii::$app->params['Attribute_CreateTime'],
            'update_time'                   => Yii::$app->params['Attribute_UpdateTime'],
            'create_by'                     => Yii::$app->params['Attribute_CreateBy'],
            'update_by'                     => Yii::$app->params['Attribute_UpdateBy'],
            'verlock'                       => 'Verlock',
        ];
    }    
    
    /**
     *
     */
    public function getUrl()
    {
        return Yii::$app->getUrlManager()->createUrl(['applicant-almamater/view', 'id' => $this->id, 'title' => $this->title]);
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
    
    
    public static function countSchoolStatus($_schoolStatus){

        $query = ApplicantAlmamater::find()
            ->where(['school_status'=>$_schoolStatus])
            ->andWhere(['tx_applicant.final_status'=> Applicant::FINAL_STATUS_YES]);
        $query->joinWith(['applicant']);
        
        $queryCount = $query->asArray()->count();
        return (!empty($queryCount)) ? $queryCount: 0 ;
    }    
    
}
