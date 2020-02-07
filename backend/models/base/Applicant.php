<?php

namespace backend\models\base;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\behaviors\BlameableBehavior;

/**
 * This is the base model class for table "tx_applicant".
 *
 * @property integer $id
 * @property integer $user_id
 * @property string $record_number
 * @property string $identity_number
 * @property string $birth_certificate_number
 * @property string $title
 * @property string $nick_name
 * @property integer $gender_status
 * @property string $birth_place
 * @property integer $date_birth
 * @property integer $religion_id
 * @property integer $citizenship_id
 * @property string $address_street
 * @property string $address_village
 * @property string $address_sub_district
 * @property string $address_city
 * @property string $address_province
 * @property string $phone_number
 * @property string $email
 * @property string $hobby
 * @property integer $blood_type
 * @property integer $height
 * @property integer $weight
 * @property integer $number_of_sibling
 * @property integer $number_of_dependent
 * @property integer $number_of_step_sibling
 * @property integer $birth_order
 * @property integer $child_status
 * @property string $native_language
 * @property string $illness
 * @property string $disability
 * @property string $file_name
 * @property integer $final_status
 * @property integer $date_final
 * @property integer $approval_status
 * @property integer $date_approval
 * @property integer $approved_by
 * @property string $description
 * @property integer $create_time
 * @property integer $update_time
 * @property integer $create_by
 * @property integer $update_by
 * @property integer $verlock
 *
 * @property \backend\models\Citizenship $citizenship
 * @property \backend\models\Religion $religion
 * @property \backend\models\User $user
 * @property \backend\models\ApplicantAcademic[] $applicantAcademics
 * @property \backend\models\ApplicantAlmamater[] $applicantAlmamaters
 * @property \backend\models\ApplicantDocument[] $applicantDocuments
 * @property \backend\models\ApplicantFamily[] $applicantFamilies
 * @property \backend\models\ApplicantGrade[] $applicantGrades
 * @property \backend\models\ApplicantStanding[] $applicantStandings
 */
class Applicant extends \yii\db\ActiveRecord
{
    use \mootensai\relation\RelationTrait;


    /**
    * This function helps \mootensai\relation\RelationTrait runs faster
    * @return array relation names of this model
    */
    public function relationNames()
    {
        return [
            'citizenship',
            'religion',
            'user',
            'applicantAcademics',
            'applicantAlmamaters',
            'applicantDocuments',
            'applicantFamilies',
            'applicantGrades',
            'applicantStandings'
        ];
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['user_id', 'gender_status', 'date_birth', 'religion_id', 'citizenship_id', 'blood_type', 'height', 'weight', 'number_of_sibling', 'number_of_dependent', 'number_of_step_sibling', 'birth_order', 'child_status', 'final_status', 'date_final', 'approval_status', 'date_approval', 'approved_by', 'create_time', 'update_time', 'create_by', 'update_by', 'verlock'], 'integer'],
            [['hobby', 'illness', 'disability', 'description'], 'string'],
            [['record_number'], 'string', 'max' => 15],
            [['identity_number', 'birth_place', 'address_street', 'address_village', 'address_sub_district', 'address_city', 'address_province', 'phone_number'], 'string', 'max' => 50],
            [['birth_certificate_number', 'title', 'nick_name', 'email', 'native_language', 'file_name'], 'string', 'max' => 100],
            [['verlock'], 'default', 'value' => '0'],
            [['verlock'], 'mootensai\components\OptimisticLockValidator']
        ];
    }

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'tx_applicant';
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
            'user_id' => 'User ID',
            'record_number' => 'Record Number',
            'identity_number' => 'Identity Number',
            'birth_certificate_number' => 'Birth Certificate Number',
            'title' => 'Title',
            'nick_name' => 'Nick Name',
            'gender_status' => 'Gender Status',
            'birth_place' => 'Birth Place',
            'date_birth' => 'Date Birth',
            'religion_id' => 'Religion ID',
            'citizenship_id' => 'Citizenship ID',
            'address_street' => 'Address Street',
            'address_village' => 'Address Village',
            'address_sub_district' => 'Address Sub District',
            'address_city' => 'Address City',
            'address_province' => 'Address Province',
            'phone_number' => 'Phone Number',
            'email' => 'Email',
            'hobby' => 'Hobby',
            'blood_type' => 'Blood Type',
            'height' => 'Height',
            'weight' => 'Weight',
            'number_of_sibling' => 'Number Of Sibling',
            'number_of_dependent' => 'Number Of Dependent',
            'number_of_step_sibling' => 'Number Of Step Sibling',
            'birth_order' => 'Birth Order',
            'child_status' => 'Child Status',
            'native_language' => 'Native Language',
            'illness' => 'Illness',
            'disability' => 'Disability',
            'file_name' => 'File Name',
            'final_status' => 'Final Status',
            'date_final' => 'Date Final',
            'approval_status' => 'Approval Status',
            'date_approval' => 'Date Approval',
            'approved_by' => 'Approved By',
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
    public function getCitizenship()
    {
        return $this->hasOne(\backend\models\Citizenship::className(), ['id' => 'citizenship_id']);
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
    public function getUser()
    {
        return $this->hasOne(\backend\models\User::className(), ['id' => 'user_id']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getApplicantAcademics()
    {
        return $this->hasMany(\backend\models\ApplicantAcademic::className(), ['applicant_id' => 'id']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getApplicantAlmamaters()
    {
        return $this->hasMany(\backend\models\ApplicantAlmamater::className(), ['applicant_id' => 'id']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getApplicantDocuments()
    {
        return $this->hasMany(\backend\models\ApplicantDocument::className(), ['applicant_id' => 'id']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getApplicantFamilies()
    {
        return $this->hasMany(\backend\models\ApplicantFamily::className(), ['applicant_id' => 'id']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getApplicantGrades()
    {
        return $this->hasMany(\backend\models\ApplicantGrade::className(), ['applicant_id' => 'id']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getApplicantStandings()
    {
        return $this->hasMany(\backend\models\ApplicantStanding::className(), ['applicant_id' => 'id']);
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
                'value' => new \yii\db\Expression('NOW()'),
            ],
            'blameable' => [
                'class' => BlameableBehavior::className(),
                'createdByAttribute' => 'create_by',
                'updatedByAttribute' => 'update_by',
            ],
        ];
    }
}
