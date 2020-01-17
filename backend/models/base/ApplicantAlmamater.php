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
 * @property string $title
 * @property string $national_registration_number
 * @property string $school_registration_number
 * @property integer $educational_stage_id
 * @property integer $school_status
 * @property string $phone_number
 * @property integer $date_graduation
 * @property integer $study_time_length
 * @property string $certificate_serial_number
 * @property string $examination_serial_number
 * @property string $examination_card_number
 * @property string $description
 * @property integer $create_time
 * @property integer $update_time
 * @property integer $create_by
 * @property integer $update_by
 * @property string $verlock
 *
 * @property \backend\models\Applicant $applicant
 * @property \backend\models\EducationalStage $educationalStage
 * @property \backend\models\Lookup $schoolStatus
 */
class ApplicantAlmamater extends \yii\db\ActiveRecord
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
            'educationalStage',
            'schoolStatus'
        ];
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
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
            'title' => 'Title',
            'national_registration_number' => 'National Registration Number',
            'school_registration_number' => 'School Registration Number',
            'educational_stage_id' => 'Educational Stage ID',
            'school_status' => 'School Status',
            'phone_number' => 'Phone Number',
            'date_graduation' => 'Date Graduation',
            'study_time_length' => 'Study Time Length',
            'certificate_serial_number' => 'Certificate Serial Number',
            'examination_serial_number' => 'Examination Serial Number',
            'examination_card_number' => 'Examination Card Number',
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
    public function getEducationalStage()
    {
        return $this->hasOne(\backend\models\EducationalStage::className(), ['id' => 'educational_stage_id']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSchoolStatus()
    {
        return $this->hasOne(\backend\models\Lookup::className(), ['id' => 'school_status']);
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
