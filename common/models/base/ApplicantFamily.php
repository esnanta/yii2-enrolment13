<?php

namespace common\models\base;

use common\base\BaseActiveRecord;
use common\models\query\ApplicantFamilyQuery;
use yii\db\ActiveQuery;

/**
 * Generated schema for applicant_family. Put custom logic in the extended model.
 *
 * @property int $id
 * @property int|null $office_id
 * @property int|null $applicant_id
 * @property int|null $event_id
 * @property int|null $family_type
 * @property string|null $title
 * @property string|null $identity_number
 * @property string|null $birth_place
 * @property string|null $date_birth
 * @property int|null $religion_id
 * @property int|null $educational_stage_id
 * @property int|null $occupation_id
 * @property int|null $income_id
 * @property string|null $phone_number
 * @property int|null $citizenship_status
 * @property string|null $address_street
 * @property string|null $address_village
 * @property string|null $address_sub_district
 * @property string|null $address_city
 * @property string|null $address_province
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
class ApplicantFamily extends BaseActiveRecord
{
    public static function tableName(): string
    {
        return '{{%applicant_family}}';
    }

    public static function find(): ApplicantFamilyQuery
    {
        return new ApplicantFamilyQuery(static::class);
    }

    public function rules(): array
    {
        return [
            [['office_id', 'applicant_id', 'event_id', 'family_type', 'title', 'identity_number', 'birth_place', 'date_birth', 'religion_id', 'educational_stage_id', 'occupation_id', 'income_id', 'phone_number', 'citizenship_status', 'address_street', 'address_village', 'address_sub_district', 'address_city', 'address_province', 'description'], 'default', 'value' => null],
            [['office_id', 'applicant_id', 'event_id', 'family_type', 'religion_id', 'educational_stage_id', 'occupation_id', 'income_id', 'citizenship_status'], 'integer'],
            [['date_birth'], 'safe'],
            [['description'], 'string'],
            [['title', 'birth_place'], 'string', 'max' => 100],
            [['identity_number', 'phone_number', 'address_street', 'address_village', 'address_sub_district', 'address_city', 'address_province'], 'string', 'max' => 50],
            [['office_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\Office::class, 'targetAttribute' => ['office_id' => 'id']],
            [['applicant_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\Applicant::class, 'targetAttribute' => ['applicant_id' => 'id']],
            [['educational_stage_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\EducationalStage::class, 'targetAttribute' => ['educational_stage_id' => 'id']],
            [['event_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\Event::class, 'targetAttribute' => ['event_id' => 'id']],
            [['income_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\Income::class, 'targetAttribute' => ['income_id' => 'id']],
            [['occupation_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\Occupation::class, 'targetAttribute' => ['occupation_id' => 'id']],
            [['religion_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\Religion::class, 'targetAttribute' => ['religion_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'office_id' => 'Office ID',
            'applicant_id' => 'Applicant ID',
            'event_id' => 'Event ID',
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
            'citizenship_status' => 'Citizenship Status',
            'address_street' => 'Address Street',
            'address_village' => 'Address Village',
            'address_sub_district' => 'Address Sub District',
            'address_city' => 'Address City',
            'address_province' => 'Address Province',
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

    public function getIncome(): ActiveQuery
    {
        return $this->hasOne(\common\models\Income::class, ['id' => 'income_id']);
    }

    public function getOccupation(): ActiveQuery
    {
        return $this->hasOne(\common\models\Occupation::class, ['id' => 'occupation_id']);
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
}
