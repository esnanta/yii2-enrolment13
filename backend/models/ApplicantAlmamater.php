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
    
    const TUITION_PAYER_FATHER              = 1; 
    const TUITION_PAYER_MOTHER              = 2; 
    const TUITION_PAYER_FATHER_MOTHER       = 3; 
    const TUITION_PAYER_GUARDIAN            = 4; 
    const TUITION_PAYER_SELF                = 5;     
     
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            
            //TAMBAHAN
            [['applicant_id','date_graduation'], 'required'],    
                
            [['applicant_id', 'event_id', 'educational_stage_id', 'school_status', 'date_graduation', 'study_time_length', 'tuition_payer', 'residence_id', 'distance', 'transportation_id', 'created_at', 'updated_at', 'created_by', 'updated_by', 'verlock'], 'integer'],
            [['address_street', 'address_village', 'address_sub_district', 'address_city', 'address_province', 'description'], 'string'],
            [['title', 'phone_number'], 'string', 'max' => 100],
            [['national_school_principal_number','national_registration_number', 'school_registration_number'], 'string', 'max' => 20],
            [['certificate_serial_number', 'examination_serial_number', 'examination_card_number'], 'string', 'max' => 15],
            [['verlock'], 'default', 'value' => '0'],
            [['verlock'], 'mootensai\components\OptimisticLockValidator'] 
        ];   
    }
	

    public static function getArrayTuitionPayer()
    {
        return [
            //MASTER
            self::TUITION_PAYER_FATHER          => 'Ayah',
            self::TUITION_PAYER_MOTHER          => 'Ibu', 
            self::TUITION_PAYER_FATHER_MOTHER   => 'Ayah Ibu', 
            self::TUITION_PAYER_GUARDIAN        => 'Wali', 
            self::TUITION_PAYER_SELF            => 'Mandiri', 
        ];
    }    
    
    public static function getOneTuitionPayer($_module = null)
    {
        if($_module)
        {
            $arrayModule = self::getArrayTuitionPayer();
            $returnValue = 'NULL';
            
            switch ($_module) {
                case ($_module == self::TUITION_PAYER_FATHER):
                    $returnValue = '<span class="label label-success">'.$arrayModule[$_module].'</span>';
                    break; 
                case ($_module == self::TUITION_PAYER_MOTHER):
                    $returnValue = '<span class="label label-success">'.$arrayModule[$_module].'</span>';
                    break;   
                case ($_module == self::TUITION_PAYER_FATHER_MOTHER):
                    $returnValue = '<span class="label label-primary">'.$arrayModule[$_module].'</span>';
                    break;
                case ($_module == self::TUITION_PAYER_GUARDIAN):
                    $returnValue = '<span class="label label-warning">'.$arrayModule[$_module].'</span>';
                    break;   
                case ($_module == self::TUITION_PAYER_SELF):
                    $returnValue = '<span class="label label-info">'.$arrayModule[$_module].'</span>';
                    break;                   
                default:
                    $returnValue = '<span class="label label-default">'.$arrayModule[$_module].'</span>';                
            }
            
            return $returnValue;            
        }
        else
            return;
    }      
    
    public static function getArraySchoolStatus()
    {
        return [
            //MASTER
            self::SCHOOL_STATUS_NATIONAL            => 'Negeri',
            self::SCHOOL_STATUS_PRIVATE             => 'Swasta', 
            self::SCHOOL_STATUS_RELIGIOUS_NATIONAL  => 'MTsN',
            self::SCHOOL_STATUS_RELIGIOUS_PRIVATE   => 'MTsS',
        ];
    }    
    
    public static function getOneSchoolStatus($_module = null)
    {
        if($_module)
        {
            $arrayModule = self::getArraySchoolStatus();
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


        $this->date_graduation = Helper::setDateToNoon($this->date_graduation);
        
        //ATUR HURUF BESAR DI AWAL KATA-KATA
        $this->title                    = strtoupper($this->title);
        $this->address_street           = ucwords($this->address_street);
        $this->address_village          = ucwords($this->address_village);
        $this->address_sub_district     = ucwords($this->address_sub_district);
        $this->address_city             = ucwords($this->address_city);
        $this->address_province         = ucwords($this->address_province);        
        
        if(empty($this->event_id)){
            $this->event_id                 = $this->applicant->event_id;
        }
        
        return parent::beforeSave($insert);
    }   
    
    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id'                                => 'ID',
            'applicant_id'                      => Yii::$app->params['Attribute_Applicant'],
            'event_id'                          => Yii::$app->params['Attribute_Event'],
            'title'                             => 'Nama Sekolah',
            'national_school_principal_number'  => Yii::$app->params['Attribute_NationalSchoolPrincipalNumber'],
            'national_registration_number'      => Yii::$app->params['Attribute_NationalRegistrationNumber'],
            'school_registration_number'        => Yii::$app->params['Attribute_SchoolRegistrationNumber'],
            'educational_stage_id'              => Yii::$app->params['Attribute_EducationalStage'],
            'school_status'                     => Yii::$app->params['Attribute_Status'],
            'date_graduation'                   => Yii::$app->params['Attribute_DateGraduation'],
            'phone_number'                      => Yii::$app->params['Attribute_PhoneNumber'],
            'study_time_length'                 => Yii::$app->params['Attribute_StudyTimeLength'],
            'tuition_payer'                     => Yii::$app->params['Attribute_TuitionPayer'],
            'certificate_serial_number'         => Yii::$app->params['Attribute_CertificateSerialNumber'],
            'examination_serial_number'         => Yii::$app->params['Attribute_ExaminationSerialNumber'],
            'examination_card_number'           => Yii::$app->params['Attribute_ExaminationCardNumber'],
            'address_street'                    => Yii::$app->params['Attribute_AddressStreet'],
            'address_village'                   => Yii::$app->params['Attribute_AddressVillage'],
            'address_sub_district'          => Yii::$app->params['Attribute_AddressSubDistrict'],
            'address_city'                  => Yii::$app->params['Attribute_AddressCity'],
            'address_province'              => Yii::$app->params['Attribute_AddressProvince'],
            'residence_id'                  => Yii::$app->params['Attribute_Residence'],
            'distance'                      => Yii::$app->params['Attribute_Distance'],
            'transportation_id'             => Yii::$app->params['Attribute_Transportation'], 
            'description'                   => Yii::$app->params['Attribute_Description'],            
            'created_at'                   => Yii::$app->params['Attribute_CreatedAt'],
            'updated_at'                   => Yii::$app->params['Attribute_UpdatedAt'],
            'created_by'                     => Yii::$app->params['Attribute_CreatedBy'],
            'updated_by'                     => Yii::$app->params['Attribute_UpdatedBy'],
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
                'createdByAttribute' => 'created_by',
                'updatedByAttribute' => 'updated_by',
            ],
            'timestamp' => [
                'class' => TimestampBehavior::className(),
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_INSERT => ['created_at', 'updated_at'],
                    ActiveRecord::EVENT_BEFORE_UPDATE => ['updated_at'],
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
