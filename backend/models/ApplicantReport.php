<?php

namespace backend\models;

use common\models\Applicant;
use common\models\EducationalStage;
use common\models\Event;
use DateTimeImmutable;
use DateTimeZone;
use Yii;
use yii\base\Model;
use yii\db\ActiveQuery;
use yii\helpers\ArrayHelper;

final class ApplicantReport extends Model
{
    private const MAX_EXPORT_ROWS = 1000;
    private const MAX_EXPORT_CELLS = 50_000;

    public mixed $event_id = null;
    public mixed $final_status = null;
    public mixed $approval_status = null;
    public mixed $gender_status = null;
    public mixed $record_from = null;
    public mixed $record_to = null;

    private const BIODATA = [
        'record_number' => 'Record Number', 'created_at' => 'Issued', 'title' => 'Name',
        'birth_place' => 'Birth Place', 'date_birth' => 'Date of birth', 'nick_name' => 'Nick Name',
        'family_card_number' => 'Family Card Number', 'identity_number' => 'Identity Number',
        'birth_certificate_number' => 'Birth Certificate Number', 'gender_status' => 'Gender',
        'address' => 'Address', 'phone_number' => 'Phone number', 'email' => 'Email',
    ];

    private const SCHOOL = [
        'title' => 'School', 'national_school_principal_number' => 'NPSN',
        'national_registration_number' => 'NISN', 'school_registration_number' => 'School Registration Number',
        'educationalStage.title' => 'Educational stage', 'school_status' => 'School Status',
        'study_time_length' => 'Study Time Length', 'phone_number' => 'Phone number',
    ];

    private const FAMILY = [
        'title' => 'Name', 'phone_number' => 'Phone number', 'educationalStage.title' => 'Educational stage',
        'occupation.title' => 'Occupation', 'income.title' => 'Income',
    ];

    private const HEALTH = [
        'blood_type' => 'Blood Type', 'height' => 'Height', 'weight' => 'Weight',
        'head_circle' => 'Head Circle', 'birth_order' => 'Birth Order',
        'number_of_sibling' => 'Number of Siblings', 'number_of_dependent' => 'Number of Dependents',
    ];

    public function rules(): array
    {
        return [
            ['event_id', 'integer', 'min' => 1],
            ['event_id', 'exist', 'targetClass' => Event::class, 'targetAttribute' => 'id'],
            [['record_from', 'record_to'], 'string', 'max' => 15],
            ['record_to', 'compare', 'compareAttribute' => 'record_from', 'operator' => '>=', 'type' => 'string',
                'when' => static fn (self $report): bool => is_string($report->record_from) && $report->record_from !== ''],
            [['final_status', 'approval_status', 'gender_status'], 'integer'],
            ['final_status', 'in', 'range' => array_keys(self::statusOptions('final_status'))],
            ['approval_status', 'in', 'range' => array_keys(self::statusOptions('approval_status'))],
            ['gender_status', 'in', 'range' => array_keys(self::statusOptions('gender_status'))],
        ];
    }

    public static function statusOptions(string $attribute): array
    {
        $labels = match ($attribute) {
            'final_status' => [Applicant::FINAL_STATUS_NO => 'Draft', Applicant::FINAL_STATUS_YES => 'Finalized'],
            'approval_status' => [Applicant::APPROVAL_STATUS_UNCONFIRM => 'Pending confirmation',
                Applicant::APPROVAL_STATUS_APPROVE => 'Approved', Applicant::APPROVAL_STATUS_REJECT => 'Rejected'],
            'gender_status' => [Applicant::GENDER_STATUS_MALE => 'Male', Applicant::GENDER_STATUS_FEMALE => 'Female'],
        };
        return array_map(static fn (string $label): string => Yii::t('backend', $label), $labels);
    }

    public function query(): ActiveQuery
    {
        $query = Applicant::find()->alias('applicant')->andWhere(['<>', 'applicant.title', '']);
        if (!$this->validate()) {
            return $query->andWhere('0=1');
        }
        return $query
            ->andFilterWhere(['applicant.event_id' => $this->event_id, 'applicant.final_status' => $this->final_status,
                'applicant.approval_status' => $this->approval_status, 'applicant.gender_status' => $this->gender_status])
            ->andFilterWhere(['>=', 'applicant.record_number', $this->record_from])
            ->andFilterWhere(['<=', 'applicant.record_number', $this->record_to]);
    }

    public function dimensions(int $count): array
    {
        $columns = count(self::headers());
        $maxRecords = min(self::MAX_EXPORT_ROWS, intdiv(self::MAX_EXPORT_CELLS, $columns) - 1);
        return [
            'records' => $count,
            'rows' => $count + 1,
            'columns' => $columns,
            'cells' => ($count + 1) * $columns,
            'maxRecords' => $maxRecords,
            'maxCells' => self::MAX_EXPORT_CELLS,
            'allowed' => $count > 0 && $count <= $maxRecords,
        ];
    }

    /** @return iterable<array> */
    public function rows(ActiveQuery $query, int $limit): iterable
    {
        $levels = [
            EducationalStage::LEVEL_SD => EducationalStage::findPreviousSchoolStage(EducationalStage::LEVEL_SD)?->id,
            EducationalStage::LEVEL_SMP => EducationalStage::findPreviousSchoolStage(EducationalStage::LEVEL_SMP)?->id,
        ];
        $records = (clone $query)->asArray()->orderBy(['applicant.record_number' => SORT_ASC, 'applicant.id' => SORT_ASC])
            ->limit($limit)->with(['event', 'user', 'applicantAlmamaters.educationalStage',
                'applicantFamilies.educationalStage', 'applicantFamilies.occupation', 'applicantFamilies.income',
                'applicantGrades']);
        foreach ($records->each(100) as $index => $record) {
            yield self::row($record, $levels, $index + 1);
        }
    }

    public static function headers(): array
    {
        $headers = array_map(static fn (string $label): string => Yii::t('backend', $label), [
            'No.', 'Event', ...array_values(self::BIODATA),
        ]);
        foreach (['SD', 'SMP'] as $level) {
            foreach (self::SCHOOL as $label) {
                $headers[] = Yii::t('backend', $label) . ' ' . $level;
            }
        }
        foreach (['Father', 'Mother', 'Guardian'] as $family) {
            foreach (self::FAMILY as $label) {
                $headers[] = Yii::t('backend', $label) . ' - ' . Yii::t('backend', $family);
            }
        }
        return [
            ...$headers,
            ...array_map(static fn (string $label): string => Yii::t('backend', $label), [
                ...array_values(self::HEALTH), 'Average Grade', 'Finalization', 'Finalized Date', 'Approval', 'Decision Date',
            ]),
        ];
    }

    private static function row(array $record, array $levels, int $number): array
    {
        $record['address'] = implode(', ', array_filter(array_intersect_key($record, array_flip([
            'address_street', 'address_village', 'address_sub_district', 'address_city', 'address_province',
        ])), static fn ($part): bool => $part !== null && $part !== ''));
        $record['email'] = ($record['user']['email'] ?? null) ?: $record['email'];
        $record['gender_status'] = self::statusOptions('gender_status')[$record['gender_status']] ?? null;
        $record['created_at'] = self::localDay($record['created_at']);
        $record['date_birth'] = substr((string) $record['date_birth'], 0, 10);
        $row = [$number, $record['event']['title'] ?? null, ...self::values($record, array_keys(self::BIODATA))];

        $schools = self::firstBy($record['applicantAlmamaters'], 'educational_stage_id');
        $schoolStatuses = [1 => 'Public', 2 => 'Private', 3 => 'MTsN', 4 => 'MTsS'];
        foreach ($levels as $id) {
            $school = $id === null ? [] : ($schools[$id] ?? []);
            $status = $schoolStatuses[$school['school_status'] ?? null] ?? null;
            $school['school_status'] = $status === null ? null : Yii::t('backend', $status);
            array_push($row, ...self::values($school, array_keys(self::SCHOOL)));
        }
        $families = self::firstBy($record['applicantFamilies'], 'family_type');
        foreach ([1, 2, 3] as $type) {
            array_push($row, ...self::values($families[$type] ?? [], array_keys(self::FAMILY)));
        }
        $grades = $record['applicantGrades'];
        $average = $grades === [] ? 0 : array_sum(array_column($grades, 'grade')) / count($grades);
        $record['blood_type'] = [1 => 'A', 2 => 'B', 3 => 'AB', 4 => 'O'][$record['blood_type']] ?? null;
        return [
            ...$row, ...self::values($record, array_keys(self::HEALTH)), round($average, 2, PHP_ROUND_HALF_UP),
            self::statusOptions('final_status')[$record['final_status']] ?? null, self::localDay($record['date_final']),
            self::statusOptions('approval_status')[$record['approval_status']] ?? null, self::localDay($record['date_approval']),
        ];
    }

    private static function firstBy(array $records, string $attribute): array
    {
        $indexed = [];
        foreach ($records as $record) {
            $key = $record[$attribute];
            if ($key !== null && (!isset($indexed[$key]) || $record['id'] < $indexed[$key]['id'])) {
                $indexed[$key] = $record;
            }
        }
        return $indexed;
    }

    private static function values(array $record, array $keys): array
    {
        return array_map(static fn (string $key) => ArrayHelper::getValue($record, $key), $keys);
    }

    private static function localDay(?string $timestamp): ?string
    {
        return $timestamp === null ? null : (new DateTimeImmutable($timestamp, new DateTimeZone('UTC')))
            ->setTimezone(new DateTimeZone('Asia/Jakarta'))->format('Y-m-d');
    }
}
