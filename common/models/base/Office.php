<?php

namespace common\models\base;

use common\base\BaseActiveRecord;
use common\models\query\OfficeQuery;
use yii\db\ActiveQuery;

/**
 * Generated schema for office. Put custom logic in the extended model.
 *
 * @property int $id
 * @property string|null $unique_id
 * @property string|null $token
 * @property string|null $title
 * @property string|null $phone_number
 * @property string|null $fax_number
 * @property string|null $email
 * @property string|null $web
 * @property string|null $address
 * @property string|null $latitude
 * @property string|null $longitude
 * @property string|null $facebook
 * @property string|null $google_plus
 * @property string|null $instagram
 * @property string|null $twitter
 * @property string|null $description
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int $is_deleted
 * @property string|null $deleted_at
 * @property int|null $deleted_by
 * @property int $verlock
 * @property string $uuid
 */
class Office extends BaseActiveRecord
{
    public static function tableName(): string
    {
        return '{{%office}}';
    }

    public static function find(): OfficeQuery
    {
        return new OfficeQuery(static::class);
    }

    public function rules(): array
    {
        return [
            [['unique_id', 'token', 'title', 'phone_number', 'fax_number', 'email', 'web', 'address', 'latitude', 'longitude', 'facebook', 'google_plus', 'instagram', 'twitter', 'description'], 'default', 'value' => null],
            [['description'], 'string'],
            [['unique_id'], 'string', 'max' => 15],
            [['token'], 'string', 'max' => 5],
            [['title', 'phone_number', 'fax_number', 'email', 'web', 'address', 'latitude', 'longitude', 'facebook', 'google_plus', 'instagram', 'twitter'], 'string', 'max' => 100],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'unique_id' => 'Unique ID',
            'token' => 'Token',
            'title' => 'Title',
            'phone_number' => 'Phone Number',
            'fax_number' => 'Fax Number',
            'email' => 'Email',
            'web' => 'Web',
            'address' => 'Address',
            'latitude' => 'Latitude',
            'longitude' => 'Longitude',
            'facebook' => 'Facebook',
            'google_plus' => 'Google Plus',
            'instagram' => 'Instagram',
            'twitter' => 'Twitter',
            'description' => 'Description',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'is_deleted' => 'Is Deleted',
            'deleted_at' => 'Deleted At',
            'deleted_by' => 'Deleted By',
            'verlock' => 'Verlock',
            'uuid' => 'Uuid',
        ];
    }

    public function getApplicantAlmamaters(): ActiveQuery
    {
        return $this->hasMany(\common\models\ApplicantAlmamater::class, ['office_id' => 'id']);
    }

    public function getApplicantDocuments(): ActiveQuery
    {
        return $this->hasMany(\common\models\ApplicantDocument::class, ['office_id' => 'id']);
    }

    public function getApplicantFamilies(): ActiveQuery
    {
        return $this->hasMany(\common\models\ApplicantFamily::class, ['office_id' => 'id']);
    }

    public function getApplicantGrades(): ActiveQuery
    {
        return $this->hasMany(\common\models\ApplicantGrade::class, ['office_id' => 'id']);
    }

    public function getApplicants(): ActiveQuery
    {
        return $this->hasMany(\common\models\Applicant::class, ['office_id' => 'id']);
    }

    public function getCreatedBy(): ActiveQuery
    {
        return $this->hasOne(\common\models\User::class, ['id' => 'created_by']);
    }

    public function getDeletedBy(): ActiveQuery
    {
        return $this->hasOne(\common\models\User::class, ['id' => 'deleted_by']);
    }

    public function getEmployments(): ActiveQuery
    {
        return $this->hasMany(\common\models\Employment::class, ['office_id' => 'id']);
    }

    public function getStaff(): ActiveQuery
    {
        return $this->hasMany(\common\models\Staff::class, ['office_id' => 'id']);
    }

    public function getUpdatedBy(): ActiveQuery
    {
        return $this->hasOne(\common\models\User::class, ['id' => 'updated_by']);
    }
}
