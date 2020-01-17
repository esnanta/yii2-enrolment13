<?php

namespace backend\models\base;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\behaviors\BlameableBehavior;

/**
 * This is the base model class for table "tx_applicant_academic".
 *
 * @property integer $id
 * @property integer $applicant_id
 * @property string $title
 * @property integer $academic_year_id
 * @property string $national_registration_number
 * @property string $school_registration_number
 * @property integer $residence_id
 * @property string $address_street
 * @property string $address_village
 * @property string $address_sub_district
 * @property string $address_city
 * @property string $address_province
 * @property integer $distance
 * @property integer $transportation_id
 * @property integer $tuition_payer_status
 * @property string $description
 * @property integer $create_time
 * @property integer $update_time
 * @property integer $create_by
 * @property integer $update_by
 * @property string $verlock
 *
 * @property \backend\models\Applicant $applicant
 * @property \backend\models\Residence $residence
 * @property \backend\models\Transportation $transportation
 * @property \backend\models\Lookup $tuitionPayerStatus
 * @property \backend\models\AcademicYear $academicYear
 */
class ApplicantAcademic extends \yii\db\ActiveRecord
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
            'residence',
            'transportation',
            'tuitionPayerStatus',
            'academicYear'
        ];
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['applicant_id', 'academic_year_id', 'residence_id', 'transportation_id', 'tuition_payer_status', 'create_time', 'update_time', 'create_by', 'update_by', 'verlock'], 'integer'],
            [['description'], 'string'],
            [['title', 'address_street', 'address_village', 'address_sub_district', 'address_city', 'address_province'], 'string', 'max' => 50],
            [['national_registration_number', 'school_registration_number'], 'string', 'max' => 20],
            [['distance'], 'string', 'max' => 4],
            [['verlock'], 'default', 'value' => '0'],
            [['verlock'], 'mootensai\components\OptimisticLockValidator']
        ];
    }

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'tx_applicant_academic';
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
            'title' => 'Title',
            'academic_year_id' => 'Academic Year ID',
            'national_registration_number' => 'National Registration Number',
            'school_registration_number' => 'School Registration Number',
            'residence_id' => 'Residence ID',
            'address_street' => 'Address Street',
            'address_village' => 'Address Village',
            'address_sub_district' => 'Address Sub District',
            'address_city' => 'Address City',
            'address_province' => 'Address Province',
            'distance' => 'Distance',
            'transportation_id' => 'Transportation ID',
            'tuition_payer_status' => 'Tuition Payer Status',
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
    public function getResidence()
    {
        return $this->hasOne(\backend\models\Residence::className(), ['id' => 'residence_id']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTransportation()
    {
        return $this->hasOne(\backend\models\Transportation::className(), ['id' => 'transportation_id']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getTuitionPayerStatus()
    {
        return $this->hasOne(\backend\models\Lookup::className(), ['id' => 'tuition_payer_status']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAcademicYear()
    {
        return $this->hasOne(\backend\models\AcademicYear::className(), ['id' => 'academic_year_id']);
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
