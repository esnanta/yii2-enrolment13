<?php

namespace backend\models;

use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

use backend\models\base\ApplicantAcademic as BaseApplicantAcademic;

/**
 * This is the model class for table "tx_applicant_academic".
 */
class ApplicantAcademic extends BaseApplicantAcademic
{
    
    
    const TUITION_PAYER_FATHER      = 1; 
    const TUITION_PAYER_MOTHER      = 2; 
    const TUITION_PAYER_GUARDIAN    = 3; 
    const TUITION_PAYER_SELF        = 4; 
    
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        
        return [
            
            //TAMBAHAN
//            [['applicant_id'], 'required'],                
            
            [['applicant_id', 'academic_year_id', 'residence_id', 'distance', 'transportation_id', 'tuition_payer_status', 'created_at', 'updated_at', 'created_by', 'updated_by', 'verlock'], 'integer'],
            [['description'], 'string'],
            [['title', 'address_street', 'address_village', 'address_sub_district', 'address_city', 'address_province'], 'string', 'max' => 50],
            [['national_registration_number', 'school_registration_number'], 'string', 'max' => 20],
            [['verlock'], 'default', 'value' => '0'],
            [['verlock'], 'mootensai\components\OptimisticLockValidator']    
        ];        
    }
	
    public static function getArrayModule()
    {
        return [
            //MASTER
            self::TUITION_PAYER_FATHER      => 'Ayah',
            self::TUITION_PAYER_MOTHER      => 'Ibu', 
            self::TUITION_PAYER_GUARDIAN    => 'Wali', 
            self::TUITION_PAYER_SELF        => 'Mandiri', 
        ];
    }    
    
    public static function getOneModule($_module = null)
    {
        if($_module)
        {
            $arrayModule = self::getArrayModule();
            $returnValue = 'NULL';
            
            switch ($_module) {
                case ($_module == self::TUITION_PAYER_FATHER):
                    $returnValue = '<span class="label label-primary">'.$arrayModule[$_module].'</span>';
                    break; 
                case ($_module == self::TUITION_PAYER_MOTHER):
                    $returnValue = '<span class="label label-success">'.$arrayModule[$_module].'</span>';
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
    
    public function beforeSave($insert) {
//        if (!parent::beforeSave($insert)) {
//            return false;
//        }
        
        //ATUR HURUF BESAR DI AWAL KATA-KATA
        $this->title                    = ucwords($this->title);
        $this->address_street           = ucwords($this->address_street);
        $this->address_village          = ucwords($this->address_village);
        $this->address_sub_district     = ucwords($this->address_sub_district);
        $this->address_city             = ucwords($this->address_city);
        $this->address_province         = ucwords($this->address_province);
    }
    
    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id'                            => 'ID',
            'applicant_id'                  => Yii::$app->params['Attribute_Applicant'],
            'title'                         => Yii::$app->params['Attribute_Title'],
            'academic_year_id'              => Yii::$app->params['Attribute_AcademicYear'],
            'national_registration_number'  => Yii::$app->params['Attribute_NationalRegistrationNumber'],
            'school_registration_number'    => Yii::$app->params['Attribute_SchoolRegistrationNumber'],
            'residence_id'                  => Yii::$app->params['Attribute_Residence'],
            'address_street'                => Yii::$app->params['Attribute_AddressStreet'],
            'address_village'               => Yii::$app->params['Attribute_AddressVillage'],
            'address_sub_district'          => Yii::$app->params['Attribute_AddressSubDistrict'],
            'address_city'                  => Yii::$app->params['Attribute_AddressCity'],
            'address_province'              => Yii::$app->params['Attribute_AddressProvince'],
            'distance'                      => Yii::$app->params['Attribute_Distance'],
            'transportation_id'             => Yii::$app->params['Attribute_Transportation'],
            'tuition_payer_status'          => Yii::$app->params['Attribute_TuitionPayer'],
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
        return Yii::$app->getUrlManager()->createUrl(['applicant-academic/view', 'id' => $this->id, 'title' => $this->title]);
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
}
