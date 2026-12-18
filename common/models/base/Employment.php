<?php

namespace common\models\base;

use common\base\BaseActiveRecord;
use common\models\query\EmploymentQuery;
use yii\db\ActiveQuery;

/**
 * Generated schema for employment. Put custom logic in the extended model.
 *
 * @property int $id
 * @property int|null $office_id
 * @property string|null $title
 * @property string|null $description
 * @property int|null $sequence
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
class Employment extends BaseActiveRecord
{
    public static function tableName(): string
    {
        return '{{%employment}}';
    }

    public static function find(): EmploymentQuery
    {
        return new EmploymentQuery(static::class);
    }

    public function rules(): array
    {
        return [
            [['office_id', 'title', 'description', 'sequence'], 'default', 'value' => null],
            [['office_id', 'sequence'], 'integer'],
            [['description'], 'string'],
            [['title'], 'string', 'max' => 100],
            [['title'], 'unique', 'filter' => static fn (\yii\db\ActiveQuery $query) => $query->withDeleted()],
            [['office_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\Office::class, 'targetAttribute' => ['office_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'office_id' => 'Office ID',
            'title' => 'Title',
            'description' => 'Description',
            'sequence' => 'Sequence',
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

    public function getOffice(): ActiveQuery
    {
        return $this->hasOne(\common\models\Office::class, ['id' => 'office_id']);
    }

    public function getStaff(): ActiveQuery
    {
        return $this->hasMany(\common\models\Staff::class, ['employment_id' => 'id']);
    }

    public function getUpdatedBy(): ActiveQuery
    {
        return $this->hasOne(\common\models\User::class, ['id' => 'updated_by']);
    }
}
