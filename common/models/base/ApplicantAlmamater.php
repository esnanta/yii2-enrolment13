<?php

namespace common\models\base;

use common\base\BaseActiveRecord;
use common\models\query\ApplicantAlmamaterQuery;
use yii\db\ActiveQuery;

/**
 * Generated schema for applicant_almamater. Put custom logic in the extended model.
 *
 * @property int $id
 * @property int|null $office_id
 * @property int|null $applicant_id
 * @property int|null $event_id
 * @property string|null $title
 * @property string|null $national_school_principal_number
 * @property string|null $national_registration_number
 * @property string|null $school_registration_number
 * @property int|null $educational_stage_id
 * @property int|null $school_status
 * @property string|null $phone_number
 * @property string|null $date_graduation
 * @property int|null $study_time_length
 * @property int|null $tuition_payer
 * @property string|null $certificate_serial_number
 * @property string|null $examination_serial_number
 * @property string|null $examination_card_number
 * @property string|null $address_street
 * @property string|null $address_village
 * @property string|null $address_sub_district
 * @property string|null $address_city
 * @property string|null $address_province
 * @property int|null $residence_id
 * @property int|null $distance
 * @property int|null $transportation_id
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
 */
class ApplicantAlmamater extends BaseActiveRecord
{
    public static function tableName(): string
    {
        return '{{%applicant_almamater}}';
    }

    public static function find(): ApplicantAlmamaterQuery
    {
        return new ApplicantAlmamaterQuery(static::class);
    }

    public function rules(): array
    {
        return [
            [['office_id', 'applicant_id', 'event_id', 'title', 'national_school_principal_number', 'national_registration_number', 'school_registration_number', 'educational_stage_id', 'school_status', 'phone_number', 'date_graduation', 'study_time_length', 'tuition_payer', 'certificate_serial_number', 'examination_serial_number', 'examination_card_number', 'address_street', 'address_village', 'address_sub_district', 'address_city', 'address_province', 'residence_id', 'distance', 'transportation_id', 'description'], 'default', 'value' => null],
            [['office_id', 'applicant_id', 'event_id', 'educational_stage_id', 'school_status', 'study_time_length', 'tuition_payer', 'residence_id', 'distance', 'transportation_id'], 'integer'],
            [['date_graduation'], 'safe'],
            [['address_street', 'address_village', 'address_sub_district', 'address_city', 'address_province', 'description'], 'string'],
            [['title', 'phone_number'], 'string', 'max' => 100],
            [['national_school_principal_number', 'national_registration_number', 'school_registration_number'], 'string', 'max' => 20],
            [['certificate_serial_number', 'examination_serial_number', 'examination_card_number'], 'string', 'max' => 15],
            [['office_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\Office::class, 'targetAttribute' => ['office_id' => 'id']],
            [['applicant_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\Applicant::class, 'targetAttribute' => ['applicant_id' => 'id']],
            [['educational_stage_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\EducationalStage::class, 'targetAttribute' => ['educational_stage_id' => 'id']],
            [['event_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\Event::class, 'targetAttribute' => ['event_id' => 'id']],
            [['residence_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\Residence::class, 'targetAttribute' => ['residence_id' => 'id']],
            [['transportation_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\Transportation::class, 'targetAttribute' => ['transportation_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'office_id' => 'Office ID',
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
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'deleted_at' => 'Deleted At',
            'deleted_by' => 'Deleted By',
            'verlock' => 'Verlock',
            'uuid' => 'Uuid',
            'is_deleted' => 'Is Deleted',
        ];
    }

    public function getApplicant(): ActiveQuery
    {
        return $this->hasOne(\common\models\Applicant::class, ['id' => 'applicant_id']);
    }

    public function getCreatedBy(): ActiveQuery
    {
        return $this->hasOne(\common\models\User::class, ['id' => 'created_by']);
    }

    public function getDeletedBy(): ActiveQuery
    {
        return $this->hasOne(\common\models\User::class, ['id' => 'deleted_by']);
    }

    public function getEducationalStage(): ActiveQuery
    {
        return $this->hasOne(\common\models\EducationalStage::class, ['id' => 'educational_stage_id']);
    }

    public function getEvent(): ActiveQuery
    {
        return $this->hasOne(\common\models\Event::class, ['id' => 'event_id']);
    }

    public function getOffice(): ActiveQuery
    {
        return $this->hasOne(\common\models\Office::class, ['id' => 'office_id']);
    }

    public function getResidence(): ActiveQuery
    {
        return $this->hasOne(\common\models\Residence::class, ['id' => 'residence_id']);
    }

    public function getTransportation(): ActiveQuery
    {
        return $this->hasOne(\common\models\Transportation::class, ['id' => 'transportation_id']);
    }

    public function getUpdatedBy(): ActiveQuery
    {
        return $this->hasOne(\common\models\User::class, ['id' => 'updated_by']);
    }
}
