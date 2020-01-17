<?php

namespace backend\models\base;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\behaviors\BlameableBehavior;

/**
 * This is the base model class for table "tx_applicant_family".
 *
 * @property integer $id
 * @property integer $applicant_id
 * @property integer $family_type
 * @property string $title
 * @property string $identity_number
 * @property string $birth_place
 * @property integer $date_birth
 * @property integer $religion_id
 * @property integer $educational_stage_id
 * @property integer $occupation_id
 * @property integer $income_id
 * @property string $phone_number
 * @property integer $citizenship_id
 * @property string $address_street
 * @property string $address_village
 * @property string $address_sub_district
 * @property string $address_city
 * @property string $address_province
 * @property string $description
 * @property integer $create_time
 * @property integer $update_time
 * @property integer $create_by
 * @property integer $update_by
 * @property string $verlock
 *
 * @property \backend\models\Applicant $applicant
 * @property \backend\models\Citizenship $citizenship
 * @property \backend\models\EducationalStage $educationalStage
 * @property \backend\models\Income $income
 * @property \backend\models\Occupation $occupation
 * @property \backend\models\Religion $religion
 * @property \backend\models\Lookup $familyType
 */
class ApplicantFamily extends \yii\db\ActiveRecord
{
    use \mootensai\relation\RelationTrait;


    /**
    * This function helps \mootensai\relation\RelationTrait runs faster
    * @return array relation names of this model
    */
    public function relationNames()
    {
        return [
            'applicant',
            'citizenship',
            'educationalStage',
            'income',
            'occupation',
            'religion',
            'familyType'
        ];
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['applicant_id', 'family_type', 'date_birth', 'religion_id', 'educational_stage_id', 'occupation_id', 'income_id', 'citizenship_id', 'create_time', 'update_time', 'create_by', 'update_by', 'verlock'], 'integer'],
            [['description'], 'string'],
            [['title', 'birth_place'], 'string', 'max' => 100],
            [['identity_number', 'phone_number', 'address_street', 'address_village', 'address_sub_district', 'address_city', 'address_province'], 'string', 'max' => 50],
            [['verlock'], 'default', 'value' => '0'],
            [['verlock'], 'mootensai\components\OptimisticLockValidator']
        ];
    }

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'tx_applicant_family';
    }

    /**
     *
     * @return string
     * overwrite function optimisticLock
     * return string name of field are used to stored optimistic lock
     *
     */
    public function optimisticLock() {
        return 'verlock';
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'applicant_id' => 'Applicant ID',
            'family_type' => 'Family Type',
            'title' => 'Title',
            'identity_number' => 'Identity Number',
            'birth_place' => 'Birth Place',
            'date_birth' => 'Date Birth',
            'religion_id' => 'Religion ID',
            'educational_stage_id' => 'Educational Stage ID',
            'occupation_id' => 'Occupation ID',
            'income_id' => 'Income ID',
            'phone_number' => 'Phone Number',
            'citizenship_id' => 'Citizenship ID',
            'address_street' => 'Address Street',
            'address_village' => 'Address Village',
            'address_sub_district' => 'Address Sub District',
            'address_city' => 'Address City',
            'address_province' => 'Address Province',
            'description' => 'Description',
            'create_time' => 'Create Time',
            'update_time' => 'Update Time',
            'create_by' => 'Create By',
            'update_by' => 'Update By',
            'verlock' => 'Verlock',
        ];
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getApplicant()
    {
        return $this->hasOne(\backend\models\Applicant::className(), ['id' => 'applicant_id']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCitizenship()
    {
        return $this->hasOne(\backend\models\Citizenship::className(), ['id' => 'citizenship_id']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEducationalStage()
    {
        return $this->hasOne(\backend\models\EducationalStage::className(), ['id' => 'educational_stage_id']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getIncome()
    {
        return $this->hasOne(\backend\models\Income::className(), ['id' => 'income_id']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getOccupation()
    {
        return $this->hasOne(\backend\models\Occupation::className(), ['id' => 'occupation_id']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getReligion()
    {
        return $this->hasOne(\backend\models\Religion::className(), ['id' => 'religion_id']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFamilyType()
    {
        return $this->hasOne(\backend\models\Lookup::className(), ['id' => 'family_type']);
    }
    
    /**
     * @inheritdoc
     * @return array mixed
     */
    public function behaviors()
    {
        return [
            'timestamp' => [
                'class' => TimestampBehavior::className(),
                'createdAtAttribute' => 'create_time',
                'updatedAtAttribute' => 'update_time',
            ],
            'blameable' => [
                'class' => BlameableBehavior::className(),
                'createdByAttribute' => 'create_by',
                'updatedByAttribute' => 'update_by',
            ],
        ];
    }
}
