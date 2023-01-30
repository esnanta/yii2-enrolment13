<?php

namespace backend\models;

use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

use backend\models\base\ApplicantFamily as BaseApplicantFamily;

use common\helper\Helper as Helper;

/**
 * This is the model class for table "tx_applicant_family".
 */
class ApplicantFamily extends BaseApplicantFamily
{
    
    const FAMILY_TYPE_FATHER        = 1; 
    const FAMILY_TYPE_MOTHER        = 2;    
    const FAMILY_TYPE_GUARDIAN      = 3;     
    
    const CITIZENSHIP_STATUS_WNI    = 1;
    const CITIZENSHIP_STATUS_WNA    = 2;
    
    public static function getArrayModule()
    {
        return [
            //MASTER
            self::FAMILY_TYPE_FATHER     => 'Ayah',
            self::FAMILY_TYPE_MOTHER     => 'Ibu', 
            self::FAMILY_TYPE_GUARDIAN   => 'Wali', 
        ];
    }    
    
    public static function getOneModule($_module = null)
    {
        if($_module)
        {
            $arrayModule = self::getArrayModule();
            $returnValue = 'NULL';
            
            switch ($_module) {
                case ($_module == self::FAMILY_TYPE_FATHER):
                    $returnValue = '<span class="label label-primary">'.$arrayModule[$_module].'</span>';
                    break; 
                case ($_module == self::FAMILY_TYPE_MOTHER):
                    $returnValue = '<span class="label label-success">'.$arrayModule[$_module].'</span>';
                    break;   
                case ($_module == self::FAMILY_TYPE_GUARDIAN):
                    $returnValue = '<span class="label label-warning">'.$arrayModule[$_module].'</span>';
                    break;                  
                default:
                    $returnValue = '<span class="label label-default">'.$arrayModule[$_module].'</span>';                
            }
            
            return $returnValue;            
        }
        else
            return;
    }        
    
    public static function getArrayCitizenshipStatus()
    {
        return [
            //MASTER
            self::CITIZENSHIP_STATUS_WNI    => 'Indonesia',
            self::CITIZENSHIP_STATUS_WNA    => 'Asing',
        ];
    }

    public static function getOneCitizenshipStatus($_module = null)
    {
        if($_module)
        {
            $arrayModule = self::getArrayCitizenshipStatus();
            $returnValue = 'NULL';

            switch ($_module) {
                case ($_module == self::CITIZENSHIP_STATUS_WNI):
                    $returnValue = '<span class="label label-primary">'.$arrayModule[$_module].'</span>';
                    break;
                case ($_module == self::CITIZENSHIP_STATUS_WNA):
                    $returnValue = '<span class="label label-warning">'.$arrayModule[$_module].'</span>';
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
    public function rules()
    {
        return [
            
            [['applicant_id'], 'required'],                
            
            [['applicant_id', 'event_id', 'family_type', 'date_birth', 'religion_id', 'educational_stage_id', 'occupation_id', 'income_id', 'citizenship_status', 'created_at', 'updated_at', 'created_by', 'updated_by', 'verlock'], 'integer'],
            [['description'], 'string'],
            [['title', 'birth_place'], 'string', 'max' => 100],
            [['identity_number', 'phone_number', 'address_street', 'address_village', 'address_sub_district', 'address_city', 'address_province'], 'string', 'max' => 50],
            [['verlock'], 'default', 'value' => '0'],
            [['verlock'], 'mootensai\components\OptimisticLockValidator']  
        ];             
    }
    
    public function beforeSave($insert) {

        $this->date_birth = Helper::setDateToNoon($this->date_birth);
        
        //ATUR HURUF BESAR DI AWAL KATA-KATA
        $this->title                    = ucwords($this->title);        
        $this->birth_place              = ucwords($this->birth_place);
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
            'id'                            => 'ID',
            'event_id'                      => Yii::$app->params['Attribute_Event'],
            'applicant_id'                  => Yii::$app->params['Attribute_Applicant'],
            'family_type'                   => 'Kategori',
            'title'                         => Yii::$app->params['Attribute_Title'],
            'identity_number'               => Yii::$app->params['Attribute_IdentityNumber'],
            'birth_place'                   => Yii::$app->params['Attribute_BirthPlace'],
            'date_birth'                    => Yii::$app->params['Attribute_DateBirth'],
            'religion_id'                   => Yii::$app->params['Attribute_Religion'],
            'educational_stage_id'          => Yii::$app->params['Attribute_EducationalStage'],
            'occupation_id'                 => Yii::$app->params['Attribute_Occupation'],
            'income_id'                     => Yii::$app->params['Attribute_Income'],
            'phone_number'                  => Yii::$app->params['Attribute_PhoneNumber'],
            'citizenship_status'            => Yii::$app->params['Attribute_Citizenship'],
            'address_street'                => Yii::$app->params['Attribute_AddressStreet'],
            'address_village'               => Yii::$app->params['Attribute_AddressVillage'],
            'address_sub_district'          => Yii::$app->params['Attribute_AddressSubDistrict'],
            'address_city'                  => Yii::$app->params['Attribute_AddressCity'],
            'address_province'              => Yii::$app->params['Attribute_AddressProvince'],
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
        return Yii::$app->getUrlManager()->createUrl(['applicant-family/view', 'id' => $this->id, 'title' => $this->title]);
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
