<?php

namespace common\models\base;

use common\base\BaseActiveRecord;
use common\models\query\ApplicantDocumentQuery;
use yii\db\ActiveQuery;

/**
 * Generated schema for applicant_document. Put custom logic in the extended model.
 *
 * @property int $id
 * @property int|null $office_id
 * @property int|null $applicant_id
 * @property int|null $event_id
 * @property int|null $document_id
 * @property string|null $title
 * @property int|null $quantity
 * @property string|null $file_name
 * @property int|null $document_status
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
class ApplicantDocument extends BaseActiveRecord
{
    public static function tableName(): string
    {
        return '{{%applicant_document}}';
    }

    public static function find(): ApplicantDocumentQuery
    {
        return new ApplicantDocumentQuery(static::class);
    }

    public function rules(): array
    {
        return [
            [['office_id', 'applicant_id', 'event_id', 'document_id', 'title', 'quantity', 'file_name', 'document_status', 'description'], 'default', 'value' => null],
            [['office_id', 'applicant_id', 'event_id', 'document_id', 'quantity', 'document_status'], 'integer'],
            [['description'], 'string'],
            [['title'], 'string', 'max' => 100],
            [['file_name'], 'string', 'max' => 200],
            [['office_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\Office::class, 'targetAttribute' => ['office_id' => 'id']],
            [['applicant_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\Applicant::class, 'targetAttribute' => ['applicant_id' => 'id']],
            [['document_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\Document::class, 'targetAttribute' => ['document_id' => 'id']],
            [['event_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\Event::class, 'targetAttribute' => ['event_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'office_id' => 'Office ID',
            'applicant_id' => 'Applicant ID',
            'event_id' => 'Event ID',
            'document_id' => 'Document ID',
            'title' => 'Title',
            'quantity' => 'Quantity',
            'file_name' => 'File Name',
            'document_status' => 'Document Status',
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

    public function getDocument(): ActiveQuery
    {
        return $this->hasOne(\common\models\Document::class, ['id' => 'document_id']);
    }

    public function getEvent(): ActiveQuery
    {
        return $this->hasOne(\common\models\Event::class, ['id' => 'event_id']);
    }

    public function getOffice(): ActiveQuery
    {
        return $this->hasOne(\common\models\Office::class, ['id' => 'office_id']);
    }

    public function getUpdatedBy(): ActiveQuery
    {
        return $this->hasOne(\common\models\User::class, ['id' => 'updated_by']);
    }
}
