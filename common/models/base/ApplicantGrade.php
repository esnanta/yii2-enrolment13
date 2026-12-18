<?php

namespace common\models\base;

use common\base\BaseActiveRecord;
use common\models\query\ApplicantGradeQuery;
use yii\db\ActiveQuery;

/**
 * Generated schema for applicant_grade. Put custom logic in the extended model.
 *
 * @property int $id
 * @property int|null $office_id
 * @property int|null $applicant_id
 * @property int|null $event_id
 * @property int|null $course_id
 * @property string|null $title
 * @property int|null $semester_id
 * @property float|null $grade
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
class ApplicantGrade extends BaseActiveRecord
{
    public static function tableName(): string
    {
        return '{{%applicant_grade}}';
    }

    public static function find(): ApplicantGradeQuery
    {
        return new ApplicantGradeQuery(static::class);
    }

    public function rules(): array
    {
        return [
            [['office_id', 'applicant_id', 'event_id', 'course_id', 'title', 'semester_id', 'grade', 'description'], 'default', 'value' => null],
            [['office_id', 'applicant_id', 'event_id', 'course_id', 'semester_id'], 'integer'],
            [['grade'], 'number'],
            [['description'], 'string'],
            [['title'], 'string', 'max' => 100],
            [['office_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\Office::class, 'targetAttribute' => ['office_id' => 'id']],
            [['applicant_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\Applicant::class, 'targetAttribute' => ['applicant_id' => 'id']],
            [['course_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\Course::class, 'targetAttribute' => ['course_id' => 'id']],
            [['event_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\Event::class, 'targetAttribute' => ['event_id' => 'id']],
            [['semester_id'], 'exist', 'skipOnError' => true, 'targetClass' => \common\models\Semester::class, 'targetAttribute' => ['semester_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'office_id' => 'Office ID',
            'applicant_id' => 'Applicant ID',
            'event_id' => 'Event ID',
            'course_id' => 'Course ID',
            'title' => 'Title',
            'semester_id' => 'Semester ID',
            'grade' => 'Grade',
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

    public function getCourse(): ActiveQuery
    {
        return $this->hasOne(\common\models\Course::class, ['id' => 'course_id']);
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

    public function getSemester(): ActiveQuery
    {
        return $this->hasOne(\common\models\Semester::class, ['id' => 'semester_id']);
    }

    public function getUpdatedBy(): ActiveQuery
    {
        return $this->hasOne(\common\models\User::class, ['id' => 'updated_by']);
    }
}
