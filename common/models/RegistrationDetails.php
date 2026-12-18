<?php

namespace common\models;

use common\base\BaseActiveRecord;
use DomainException;
use Yii;
use yii\helpers\ArrayHelper;
use yii\validators\DateValidator;

final class RegistrationDetails
{
    private const SECTIONS = [
        'school' => [
            ApplicantAlmamater::class, ['educational_stage_id', 'title'], ['educational_stage_id'],
            ['national_school_principal_number', 'school_status', 'national_registration_number',
                'school_registration_number', 'tuition_payer', 'study_time_length', 'date_graduation',
                'certificate_serial_number', 'examination_serial_number', 'examination_card_number',
                'address_street', 'address_village', 'address_sub_district', 'address_city', 'address_province',
                'residence_id', 'transportation_id', 'distance', 'phone_number', 'description'],
        ],
        'family' => [
            ApplicantFamily::class, ['family_type', 'title'], ['family_type'],
            ['identity_number', 'birth_place', 'date_birth', 'religion_id', 'citizenship_status',
                'educational_stage_id', 'occupation_id', 'income_id', 'address_street', 'address_village',
                'address_sub_district', 'address_city', 'address_province', 'phone_number', 'description'],
        ],
        'grade' => [ApplicantGrade::class, ['semester_id', 'course_id', 'grade'], ['semester_id', 'course_id'], []],
        'document' => [ApplicantDocument::class, ['document_id'], ['document_id'], []],
    ];

    private const REFERENCES = [
        'educational_stage_id' => EducationalStage::class,
        'occupation_id' => Occupation::class,
        'religion_id' => Religion::class,
        'income_id' => Income::class,
        'residence_id' => Residence::class,
        'transportation_id' => Transportation::class,
        'semester_id' => Semester::class,
        'course_id' => Course::class,
        'document_id' => Document::class,
    ];

    private const IGNORED_SCHOOL_FIELDS = [
        'date_graduation', 'certificate_serial_number', 'examination_serial_number', 'examination_card_number',
    ];

    public const DATE_FIELDS = ['date_birth', 'date_graduation'];

    public static function sections(): array
    {
        return [
            'family' => Yii::t('frontend', 'Family'),
            'school' => Yii::t('frontend', 'Almamater'),
            'grade' => Yii::t('frontend', 'Grade'),
            'document' => Yii::t('frontend', 'Document'),
        ];
    }

    public function __construct(private readonly string $section)
    {
        if (!isset(self::SECTIONS[$section])) {
            throw new DomainException(Yii::t('frontend', 'Registration section is unavailable.'));
        }
    }

    public function fields(): array
    {
        return array_merge($this->summaryFields(), self::SECTIONS[$this->section][3]);
    }

    public function summaryFields(): array
    {
        return self::SECTIONS[$this->section][1];
    }

    public function options(): array
    {
        $fields = array_flip($this->fields());
        $options = array_intersect_key([
            'family_type' => [ApplicantFamily::FAMILY_TYPE_FATHER => Yii::t('frontend', 'Father'),
                ApplicantFamily::FAMILY_TYPE_MOTHER => Yii::t('frontend', 'Mother'),
                ApplicantFamily::FAMILY_TYPE_GUARDIAN => Yii::t('frontend', 'Guardian')],
            'citizenship_status' => [Applicant::CITIZENSHIP_STATUS_WNI => Yii::t('frontend', 'Indonesian'), Applicant::CITIZENSHIP_STATUS_WNA => Yii::t('frontend', 'Foreign')],
            'school_status' => [1 => Yii::t('frontend', 'Public'), 2 => Yii::t('frontend', 'Private'), 3 => 'MTsN', 4 => 'MTsS'],
            'tuition_payer' => [1 => Yii::t('frontend', 'Father'), 2 => Yii::t('frontend', 'Mother'), 3 => Yii::t('frontend', 'Father and mother'), 4 => Yii::t('frontend', 'Guardian'), 5 => Yii::t('frontend', 'Self')],
        ], $fields);
        foreach (array_intersect_key(self::REFERENCES, $fields) as $field => $reference) {
            $order = $reference::getTableSchema()->getColumn('sequence') === null ? 'title' : 'sequence';
            $options[$field] = ArrayHelper::map($reference::find()->select(['id', 'title'])
                ->orderBy([$order => SORT_ASC, 'id' => SORT_ASC])->asArray()->all(), 'id', 'title');
        }
        return $options;
    }

    public function rows(Applicant $applicant): array
    {
        $class = self::SECTIONS[$this->section][0];
        return $class::find()->andWhere(['applicant_id' => $applicant->id])->orderBy('id')->all();
    }

    public function record(Applicant $applicant, ?int $id): ?BaseActiveRecord
    {
        $class = self::SECTIONS[$this->section][0];
        return $id === null
            ? new $class(['applicant_id' => $applicant->id, 'office_id' => $applicant->office_id, 'event_id' => $applicant->event_id])
            : $class::find()->byId($id)->andWhere(['applicant_id' => $applicant->id])->one();
    }

    /** Required fields for finalization, independently of draft validation. */
    public function requiredFields(): array
    {
        $optional = ['description'];
        if ($this->section === 'school') {
            // Legacy graduation fields are candidates for removal and do not contribute to completeness.
            $optional = array_merge($optional, self::IGNORED_SCHOOL_FIELDS);
        }
        return array_values(array_diff($this->fields(), $optional));
    }

    public static function completeness(Applicant $applicant): array
    {
        $storage = new RegistrationDocuments();
        $sections = [];
        $count = static function (?BaseActiveRecord $row, array $fields, array $options = []): int {
            $filled = 0;
            foreach ($fields as $field) {
                $value = $row?->getAttribute($field);
                if ($value !== null && is_scalar($value) && trim((string) $value) !== ''
                    && (!isset($options[$field]) || array_key_exists((string) $value, $options[$field]))) {
                    ++$filled;
                }
            }
            return $filled;
        };
        $add = static function (string $key, string $label, int $filled, int $required) use (&$sections): void {
            $sections[$key] = ['label' => $label, 'filled' => $filled, 'required' => $required,
                'percent' => $required === 0 ? 100 : (int) floor(100 * $filled / $required)];
        };
        $biodata = clone $applicant;
        $biodata->scenario = Applicant::SCENARIO_REGISTRATION;
        $biodata->validate(Registration::FIELDS);
        $requiredBiodata = Registration::requiredBiodataFields();
        $valid = array_diff($requiredBiodata, array_keys($biodata->errors));
        $invalidOptional = count(array_intersect(Registration::OPTIONAL_FIELDS, array_keys($biodata->errors)));
        $add('applicant', Yii::t('frontend', 'Applicant'),
            $count($applicant, $valid) + (int) $storage->hasPortrait($applicant->file_name),
            count($requiredBiodata) + 1 + $invalidOptional);
        foreach (self::sections() as $section => $label) {
            $details = new self($section);
            $rows = $details->rows($applicant);
            $fields = $details->requiredFields();
            $options = $details->options();
            $filled = 0;
            $required = 0;
            if ($section === 'school') {
                $byStage = [];
                foreach ($rows as $row) {
                    $byStage[$row->educational_stage_id][] = $row;
                }
                foreach (EducationalStage::PREVIOUS_SCHOOL_LEVELS as $level => $title) {
                    try {
                        $stage = EducationalStage::findPreviousSchoolStage($level);
                    } catch (DomainException) {
                        $stage = null;
                    }
                    $matches = $stage === null ? [] : ($byStage[$stage->id] ?? []);
                    $filled += $count(count($matches) === 1 ? $matches[0] : null, $fields, $options);
                    $required += count($fields);
                }
            } elseif ($section === 'family') {
                $byType = ArrayHelper::index($rows, 'family_type');
                $guardian = $byType[ApplicantFamily::FAMILY_TYPE_GUARDIAN] ?? null;
                $types = [ApplicantFamily::FAMILY_TYPE_FATHER, ApplicantFamily::FAMILY_TYPE_MOTHER];
                if ($guardian !== null && $count($guardian, array_diff($details->fields(), ['family_type'])) > 0) {
                    $types[] = ApplicantFamily::FAMILY_TYPE_GUARDIAN;
                }
                foreach ($types as $type) {
                    $filled += $count($byType[$type] ?? null, $fields, $options);
                    $required += count($fields);
                }
            } elseif ($section === 'grade') {
                $byPair = [];
                foreach ($rows as $row) {
                    $byPair[$row->semester_id][$row->course_id][] = $row;
                }
                foreach (array_keys($options['semester_id']) as $semester) {
                    foreach (array_keys($options['course_id']) as $course) {
                        $matches = $byPair[$semester][$course] ?? [];
                        $row = count($matches) === 1 ? $matches[0] : null;
                        ++$required;
                        if ($row !== null && preg_match('/^\\d{1,16}(?:\\.\\d{1,2})?$/D', (string) $row->grade)) {
                            ++$filled;
                        }
                    }
                }
            } else {
                $byDocument = ArrayHelper::index($rows, 'document_id');
                foreach (array_keys($options['document_id']) as $id) {
                    ++$required;
                    $row = $byDocument[$id] ?? null;
                    $stream = $storage->stream($row?->file_name);
                    if (is_resource($stream)) {
                        fclose($stream);
                        ++$filled;
                    }
                }
            }
            $add($section, $label, $filled, $required);
        }
        $filled = array_sum(array_column($sections, 'filled'));
        $required = array_sum(array_column($sections, 'required'));
        return ['sections' => $sections, 'percent' => (int) floor(100 * $filled / $required),
            'complete' => $filled === $required];
    }

    public function validate(BaseActiveRecord $detail, array $input): bool
    {
        $fields = $this->fields();
        if ($this->section === 'family' && $detail->family_type !== null) {
            if (array_key_exists('family_type', $input)
                && (!is_scalar($input['family_type']) || (string) $input['family_type'] !== (string) $detail->family_type)) {
                $detail->addError('family_type', Yii::t('frontend', 'This option is unavailable.'));
                return false;
            }
            unset($input['family_type']);
        }
        if ($this->section === 'school') {
            $field = 'educational_stage_id';
            if (array_key_exists($field, $input)
                && (!is_scalar($input[$field]) || (string) $input[$field] !== (string) $detail->$field)) {
                $detail->addError($field, Yii::t('frontend', 'This option is unavailable.'));
                return false;
            }
            unset($input[$field]);
            // Preserve historical graduation data; these fields are not exposed in the form.
            foreach (self::IGNORED_SCHOOL_FIELDS as $field) {
                unset($input[$field]);
            }
        }
        if ($this->section === 'grade' && !$detail->isNewRecord) {
            foreach (['course_id', 'semester_id'] as $field) {
                if (array_key_exists($field, $input)
                    && (!is_scalar($input[$field]) || (string) $input[$field] !== (string) $detail->$field)) {
                    $detail->addError($field, Yii::t('frontend', 'This option is unavailable.'));
                    return false;
                }
                unset($input[$field]);
            }
        }
        $detail->setAttributes(array_intersect_key($input, array_flip($fields)));
        $detail->validate($fields);
        [, $required, $identity] = self::SECTIONS[$this->section];
        $options = $this->options();
        if ($this->section === 'family' && (int) $detail->family_type === ApplicantFamily::FAMILY_TYPE_GUARDIAN) {
            $hasData = false;
            foreach (array_diff($fields, ['family_type']) as $field) {
                $value = $detail->getAttribute($field);
                if ($value !== null && (!is_scalar($value) || trim((string) $value) !== '')) {
                    $hasData = true;
                    break;
                }
            }
            if (!$hasData) {
                $required = ['family_type'];
            }
        }
        foreach ($required as $field) {
            $value = $detail->getAttribute($field);
            if ($value === null || (is_string($value) && trim($value) === '')) {
                $detail->addError($field, Yii::t('frontend', 'This field is required.'));
            }
        }
        foreach ($options as $field => $values) {
            $value = $detail->getAttribute($field);
            if ($value !== null && (!is_scalar($value) || !array_key_exists((string) $value, $values))) {
                $detail->addError($field, Yii::t('frontend', 'This option is unavailable.'));
            }
        }
        foreach (array_intersect(self::DATE_FIELDS, array_keys($input), $fields) as $field) {
            if ($detail->$field === null) {
                continue;
            }
            $validator = new DateValidator(['format' => 'php:Y-m-d', 'strictDateFormat' => true]);
            $validator->validateAttribute($detail, $field);
            if (!$detail->hasErrors($field)) {
                $original = $detail->getOldAttribute($field);
                $detail->$field = substr((string) $original, 0, 10) === $detail->$field
                    ? $original : $detail->$field . ' 12:00:00';
            }
        }
        if ($this->section === 'grade' && !$detail->hasErrors('grade')
            && !preg_match('/^\d{1,16}(?:\.\d{1,2})?$/D', (string) $detail->grade)) {
            $detail->addError('grade', Yii::t('frontend', 'Enter a nonnegative grade with at most two decimal places.'));
        }
        if (!$detail->hasErrors() && ($detail->isNewRecord || $detail->getDirtyAttributes($identity) !== [])
            && $detail::find()->andWhere(['applicant_id' => $detail->applicant_id] + $detail->getAttributes($identity))
                ->andFilterWhere(['<>', 'id', $detail->id])->exists()) {
            $detail->addError($identity[0], Yii::t('frontend', 'An entry with this selection has already been saved.'));
        }
        return !$detail->hasErrors();
    }
}
