<?php

namespace backend\models\base;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\behaviors\BlameableBehavior;

/**
 * This is the base model class for table "tx_applicant_almamater".
 *
 * @property integer $id
 * @property integer $applicant_id
 * @property integer $event_id
 * @property string $title
 * @property string $national_school_principal_number
 * @property string $national_registration_number
 * @property string $school_registration_number
 * @property integer $educational_stage_id
 * @property integer $school_status
 * @property string $phone_number
 * @property integer $date_graduation
 * @property integer $study_time_length
 * @property integer $tuition_payer
 * @property string $certificate_serial_number
 * @property string $examination_serial_number
 * @property string $examination_card_number
 * @property string $address_street
 * @property string $address_village
 * @property string $address_sub_district
 * @property string $address_city
 * @property string $address_province
 * @property integer $residence_id
 * @property integer $distance
 * @property integer $transportation_id
 * @property string $description
 * @property integer $created_at
 * @property integer $updated_at
 * @property integer $created_by
 * @property integer $updated_by
 * @property integer $verlock
 *
 * @property \backend\models\Applicant $applicant
 * @property \backend\models\EducationalStage $educationalStage
 * @property \backend\models\Event $event
 * @property \backend\models\Residence $residence
 * @property \backend\models\Transportation $transportation
 */
class ApplicantAlmamater extends \yii\db\ActiveRecord
{
    use \mootensai\relation\RelationTrait;

    private $_rt_softdelete;
    private $_rt_softrestore;

    public function __construct(){
        parent::__construct();
        $this->_rt_softdelete = [
            'deleted_by' => \Yii::$app->user->id,
            'deleted_at' => date('Y-m-d H:i:s'),
        ];
        $this->_rt_softrestore = [
            'deleted_by' => 0,
            'deleted_at' => date('Y-m-d H:i:s'),
        ];
    }

    /**
    * This function helps \mootensai\relation\RelationTrait runs faster
    * @return array relation names of this model
    */
    public function relationNames()
    {
        return [
            'applicant',
            'educationalStage',
            'event',
            'residence',
            'transportation'
        ];
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['applicant_id', 'event_id', 'educational_stage_id', 'school_status', 'date_graduation', 'study_time_length', 'tuition_payer', 'residence_id', 'distance', 'transportation_id', 'created_at', 'updated_at', 'created_by', 'updated_by', 'verlock'], 'integer'],
            [['address_street', 'address_village', 'address_sub_district', 'address_city', 'address_province', 'description'], 'string'],
            [['title', 'phone_number'], 'string', 'max' => 100],
            [['national_school_principal_number', 'national_registration_number', 'school_registration_number'], 'string', 'max' => 20],
            [['certificate_serial_number', 'examination_serial_number', 'examination_card_number'], 'string', 'max' => 15],
            [['verlock'], 'default', 'value' => '0'],
            [['verlock'], 'mootensai\components\OptimisticLockValidator']
        ];
    }

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'tx_applicant_almamater';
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
            'event_id' => 'Event ID',
            'title' => 'Title',
            'national_school_principal_number' => 'National School Principal Number',
            'national_registration_number' => 'National Registration Number',
            'school_registration_number' => 'School Registration Number',
            'educational_stage_id' => 'Educational Stage ID',
            'school_status' => 'School Status',
            'phone_number' => 'Phone Number',
            'date_graduation' => 'Date Graduation',
            'study_time_length' => 'Study Time Length',
            'tuition_payer' => 'Tuition Payer',
            'certificate_serial_number' => 'Certificate Serial Number',
            'examination_serial_number' => 'Examination Serial Number',
            'examination_card_number' => 'Examination Card Number',
            'address_street' => 'Address Street',
            'address_village' => 'Address Village',
            'address_sub_district' => 'Address Sub District',
            'address_city' => 'Address City',
            'address_province' => 'Address Province',
            'residence_id' => 'Residence ID',
            'distance' => 'Distance',
            'transportation_id' => 'Transportation ID',
            'description' => 'Description',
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
    public function getEducationalStage()
    {
        return $this->hasOne(\backend\models\EducationalStage::className(), ['id' => 'educational_stage_id']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEvent()
    {
        return $this->hasOne(\backend\models\Event::className(), ['id' => 'event_id']);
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
     * @inheritdoc
     * @return array mixed
     */
    public function behaviors()
    {
        return [
            'timestamp' => [
                'class' => TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
                'value' => new \yii\db\Expression('NOW()'),
            ],
            'blameable' => [
                'class' => BlameableBehavior::className(),
                'createdByAttribute' => 'created_by',
                'updatedByAttribute' => 'updated_by',
            ],
        ];
    }
}
