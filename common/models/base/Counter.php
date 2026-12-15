<?php

namespace common\models\base;

use common\base\BaseActiveRecord;
use common\models\query\CounterQuery;
use yii\db\ActiveQuery;

/**
 * Generated schema for counter. Put custom logic in the extended model.
 *
 * @property string $id
 * @property int|null $counter
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int $is_deleted
 * @property int|null $deleted_by
 * @property int $verlock
 * @property string $uuid
 * @property string|null $created_at
 * @property string|null $updated_at
 * @property string|null $deleted_at
 */
class Counter extends BaseActiveRecord
{
    public static function tableName(): string
    {
        return '{{%counter}}';
    }

    public static function find(): CounterQuery
    {
        return new CounterQuery(static::class);
    }

    public function rules(): array
    {
        return [
            [['counter'], 'default', 'value' => null],
            [['counter'], 'integer'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'counter' => 'Counter',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'is_deleted' => 'Is Deleted',
            'deleted_by' => 'Deleted By',
            'verlock' => 'Verlock',
            'uuid' => 'Uuid',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'deleted_at' => 'Deleted At',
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

    public function getUpdatedBy(): ActiveQuery
    {
        return $this->hasOne(\common\models\User::class, ['id' => 'updated_by']);
    }
}
