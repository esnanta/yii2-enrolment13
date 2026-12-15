<?php

namespace common\models\base;

use common\base\BaseActiveRecord;
use common\models\query\ApplicantQuery;
use yii\db\ActiveQuery;

/**
 * Generated schema for applicant. Put custom logic in the extended model.
 *
 * @property int $id
 * @property int|null $office_id
 * @property int|null $event_id
 * @property int|null $user_id
 * @property string|null $email
 * @property string|null $record_number
 * @property string|null $family_card_number
 * @property string|null $identity_number
 * @property string|null $birth_certificate_number
 * @property string|null $title
 * @property string|null $nick_name
 * @property int|null $gender_status
 * @property string|null $birth_place
 * @property string|null $date_birth
 * @property int|null $religion_id
 * @property int|null $citizenship_status
 * @property string|null $address_street
 * @property string|null $address_village
 * @property string|null $address_sub_district
 * @property string|null $address_city
 * @property string|null $address_province
 * @property string|null $phone_number
 * @property string|null $hobby
 * @property int|null $blood_type
 * @property int|null $height
 * @property int|null $weight
 * @property int|null $head_circle
 * @property int|null $number_of_sibling
 * @property int|null $number_of_dependent
 * @property int|null $number_of_step_sibling
 * @property int|null $birth_order
 * @property int|null $child_status
 * @property string|null $native_language
 * @property string|null $illness
 * @property string|null $disability
 * @property string|null $file_name
 * @property int|null $final_status
 * @property string|null $date_final
 * @property int|null $approval_status
 * @property int|null $approved_by
 * @property string|null $description
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property string|null $deleted_at
 * @property int|null $deleted_by
 * @property int $verlock
 * @property string $uuid
 * @property int $is_deleted
 * @property string|null $date_approval
 */
class Applicant extends BaseActiveRecord
{
    public static function tableName(): string
    {
        return '{{%applicant}}';
    }

    public static function find(): ApplicantQuery
    {
        return new ApplicantQuery(static::class);
    }

    public function rules(): array
    {
        return [
            [['office_id', 'event_id', 'user_id', 'email', 'record_number', 'family_card_number', 'identity_number', 'birth_certificate_number', 'title', 'nick_name', 'gender_status', 'birth_place', 'date_birth', 'religion_id', 'citizenship_status', 'address_street', 'address_village', 'address_sub_district', 'address_city', 'address_province', 'phone_number', 'hobby', 'blood_type', 'height', 'weight', 'head_circle', 'number_of_sibling', 'number_of_dependent', 'number_of_step_sibling', 'birth_order', 'child_status', 'native_language', 'illness', 'disability', 'file_name', 'final_status', 'date_final', 'approval_status', 'approved_by', 'description', 'date_approval'], 'default', 'value' => null],
            [['office_id', 'event_id', 'user_id', 'gender_status', 'religion_id', 'citizenship_status', 'blood_type', 'height', 'weight', 'head_circle', 'number_of_sibling', 'number_of_dependent', 'number_of_step_sibling', 'birth_order', 'child_status', 'final_status', 'approval_status', 'approved_by'], 'integer'],
            [['date_birth', 'date_final', 'date_approval'], 'safe'],
            [['hobby', 'illness', 'disability', 'description'], 'string'],
            [['email', 'title', 'nick_name', 'native_language', 'file_name'], 'string', 'max' => 100],
            [['record_number'], 'string', 'max' => 15],
            [['family_card_number', 'identity_number', 'birth_certificate_number', 'birth_place', 'address_street', 'address_village', 'address_sub_district', 'address_city', 'address_province', 'phone_number'], 'string', 'max' => 50],
            [['approved_by'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\User::class, 'targetAttribute' => ['approved_by' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\User::class, 'targetAttribute' => ['user_id' => 'id']],
            [['event_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\Event::class, 'targetAttribute' => ['event_id' => 'id']],
            [['office_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\Office::class, 'targetAttribute' => ['office_id' => 'id']],
            [['religion_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\Religion::class, 'targetAttribute' => ['religion_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'office_id' => 'Office ID',
            'event_id' => 'Event ID',
            'user_id' => 'User ID',
            'email' => 'Email',
            'record_number' => 'Record Number',
            'family_card_number' => 'Family Card Number',
            'identity_number' => 'Identity Number',
            'birth_certificate_number' => 'Birth Certificate Number',
            'title' => 'Title',
            'nick_name' => 'Nick Name',
            'gender_status' => 'Gender Status',
            'birth_place' => 'Birth Place',
            'date_birth' => 'Date Birth',
            'religion_id' => 'Religion ID',
            'citizenship_status' => 'Citizenship Status',
            'address_street' => 'Address Street',
            'address_village' => 'Address Village',
            'address_sub_district' => 'Address Sub District',
            'address_city' => 'Address City',
            'address_province' => 'Address Province',
            'phone_number' => 'Phone Number',
            'hobby' => 'Hobby',
            'blood_type' => 'Blood Type',
            'height' => 'Height',
            'weight' => 'Weight',
            'head_circle' => 'Head Circle',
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
            'approved_by' => 'Approved By',
            'description' => 'Description',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'deleted_at' => 'Deleted At',
            'deleted_by' => 'Deleted By',
            'verlock' => 'Verlock',
            'uuid' => 'Uuid',
            'is_deleted' => 'Is Deleted',
            'date_approval' => 'Date Approval',
        ];
    }

    public function getApplicantAlmamaters(): ActiveQuery
    {
        return $this->hasMany(\common\models\ApplicantAlmamater::class, ['applicant_id' => 'id']);
    }

    public function getApplicantDocuments(): ActiveQuery
    {
        return $this->hasMany(\common\models\ApplicantDocument::class, ['applicant_id' => 'id']);
    }

    public function getApplicantFamilies(): ActiveQuery
    {
        return $this->hasMany(\common\models\ApplicantFamily::class, ['applicant_id' => 'id']);
    }

    public function getApplicantGrades(): ActiveQuery
    {
        return $this->hasMany(\common\models\ApplicantGrade::class, ['applicant_id' => 'id']);
    }

    public function getApprovedBy(): ActiveQuery
    {
        return $this->hasOne(\common\models\User::class, ['id' => 'approved_by']);
    }

    public function getCreatedBy(): ActiveQuery
    {
        return $this->hasOne(\common\models\User::class, ['id' => 'created_by']);
    }

    public function getDeletedBy(): ActiveQuery
    {
        return $this->hasOne(\common\models\User::class, ['id' => 'deleted_by']);
    }

    public function getEvent(): ActiveQuery
    {
        return $this->hasOne(\common\models\Event::class, ['id' => 'event_id']);
    }

    public function getOffice(): ActiveQuery
    {
        return $this->hasOne(\common\models\Office::class, ['id' => 'office_id']);
    }

    public function getReligion(): ActiveQuery
    {
        return $this->hasOne(\common\models\Religion::class, ['id' => 'religion_id']);
    }

    public function getUpdatedBy(): ActiveQuery
    {
        return $this->hasOne(\common\models\User::class, ['id' => 'updated_by']);
    }

    public function getUser(): ActiveQuery
    {
        return $this->hasOne(\common\models\User::class, ['id' => 'user_id']);
    }
}
