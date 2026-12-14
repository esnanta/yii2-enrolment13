<?php

namespace common\models\base;

use common\base\BaseActiveRecord;
use common\models\query\IncomeQuery;
use yii\db\ActiveQuery;

/**
 * Generated schema for income. Put custom logic in the extended model.
 *
 * @property int $id
 * @property string|null $title
 * @property int|null $sequence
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
class Income extends BaseActiveRecord
{
    public static function tableName(): string
    {
        return '{{%income}}';
    }

    public static function find(): IncomeQuery
    {
        return new IncomeQuery(static::class);
    }

    public function rules(): array
    {
        return [
            [['title', 'sequence', 'description'], 'default', 'value' => null],
            [['sequence'], 'integer'],
            [['description'], 'string'],
            [['title'], 'string', 'max' => 100],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'title' => 'Title',
            'sequence' => 'Sequence',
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

    public function getApplicantFamilies(): ActiveQuery
    {
        return $this->hasMany(\common\models\ApplicantFamily::class, ['income_id' => 'id']);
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
