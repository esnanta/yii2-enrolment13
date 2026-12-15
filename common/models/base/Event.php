<?php

namespace common\models\base;

use common\base\BaseActiveRecord;
use common\models\query\EventQuery;
use yii\db\ActiveQuery;

/**
 * Generated schema for event. Put custom logic in the extended model.
 *
 * @property int $id
 * @property string|null $title
 * @property string|null $date_start
 * @property string|null $date_end
 * @property string|null $location
 * @property string|null $content
 * @property int|null $view_counter
 * @property string|null $description
 * @property int|null $is_open_registration
 * @property int|null $is_using_comingsoon
 * @property int|null $is_active
 * @property int|null $days_for_comingsoon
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
class Event extends BaseActiveRecord
{
    public static function tableName(): string
    {
        return '{{%event}}';
    }

    public static function find(): EventQuery
    {
        return new EventQuery(static::class);
    }

    public function rules(): array
    {
        return [
            [['title', 'date_start', 'date_end', 'location', 'content', 'view_counter', 'description', 'is_open_registration', 'is_using_comingsoon', 'is_active', 'days_for_comingsoon'], 'default', 'value' => null],
            [['date_start', 'date_end'], 'safe'],
            [['location', 'content', 'description'], 'string'],
            [['view_counter', 'is_open_registration', 'is_using_comingsoon', 'is_active', 'days_for_comingsoon'], 'integer'],
            [['title'], 'string', 'max' => 200],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'title' => 'Title',
            'date_start' => 'Date Start',
            'date_end' => 'Date End',
            'location' => 'Location',
            'content' => 'Content',
            'view_counter' => 'View Counter',
            'description' => 'Description',
            'is_open_registration' => 'Is Open Registration',
            'is_using_comingsoon' => 'Is Using Comingsoon',
            'is_active' => 'Is Active',
            'days_for_comingsoon' => 'Days For Comingsoon',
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
        return $this->hasMany(\common\models\ApplicantAlmamater::class, ['event_id' => 'id']);
    }

    public function getApplicantDocuments(): ActiveQuery
    {
        return $this->hasMany(\common\models\ApplicantDocument::class, ['event_id' => 'id']);
    }

    public function getApplicantFamilies(): ActiveQuery
    {
        return $this->hasMany(\common\models\ApplicantFamily::class, ['event_id' => 'id']);
    }

    public function getApplicantGrades(): ActiveQuery
    {
        return $this->hasMany(\common\models\ApplicantGrade::class, ['event_id' => 'id']);
    }

    public function getApplicants(): ActiveQuery
    {
        return $this->hasMany(\common\models\Applicant::class, ['event_id' => 'id']);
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
