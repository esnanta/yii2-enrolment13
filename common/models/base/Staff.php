<?php

namespace common\models\base;

use common\base\BaseActiveRecord;
use common\models\query\StaffQuery;
use yii\db\ActiveQuery;

/**
 * Generated schema for staff. Put custom logic in the extended model.
 *
 * @property int $id
 * @property int|null $office_id
 * @property int|null $user_id
 * @property int|null $employment_id
 * @property string|null $title
 * @property string $initial
 * @property string|null $identity_number
 * @property string|null $phone_number
 * @property int|null $gender_status
 * @property int|null $active_status
 * @property string|null $address
 * @property string|null $asset_name
 * @property string|null $email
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
class Staff extends BaseActiveRecord
{
    public static function tableName(): string
    {
        return '{{%staff}}';
    }

    public static function find(): StaffQuery
    {
        return new StaffQuery(static::class);
    }

    public function rules(): array
    {
        return [
            [['office_id', 'user_id', 'employment_id', 'title', 'identity_number', 'phone_number', 'gender_status', 'active_status', 'address', 'asset_name', 'email', 'description'], 'default', 'value' => null],
            [['office_id', 'user_id', 'employment_id', 'gender_status', 'active_status'], 'integer'],
            [['initial'], 'required'],
            [['address', 'description'], 'string'],
            [['title', 'identity_number', 'email'], 'string', 'max' => 100],
            [['initial'], 'string', 'max' => 10],
            [['phone_number'], 'string', 'max' => 50],
            [['asset_name'], 'string', 'max' => 200],
            [['office_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\Office::class, 'targetAttribute' => ['office_id' => 'id']],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\User::class, 'targetAttribute' => ['user_id' => 'id']],
            [['employment_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\Employment::class, 'targetAttribute' => ['employment_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'office_id' => 'Office ID',
            'user_id' => 'User ID',
            'employment_id' => 'Employment ID',
            'title' => 'Title',
            'initial' => 'Initial',
            'identity_number' => 'Identity Number',
            'phone_number' => 'Phone Number',
            'gender_status' => 'Gender Status',
            'active_status' => 'Active Status',
            'address' => 'Address',
            'asset_name' => 'Asset Name',
            'email' => 'Email',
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

    public function getCreatedBy(): ActiveQuery
    {
        return $this->hasOne(\common\models\User::class, ['id' => 'created_by']);
    }

    public function getDeletedBy(): ActiveQuery
    {
        return $this->hasOne(\common\models\User::class, ['id' => 'deleted_by']);
    }

    public function getEmployment(): ActiveQuery
    {
        return $this->hasOne(\common\models\Employment::class, ['id' => 'employment_id']);
    }

    public function getOffice(): ActiveQuery
    {
        return $this->hasOne(\common\models\Office::class, ['id' => 'office_id']);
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
