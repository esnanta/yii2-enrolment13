<?php

namespace common\models;

use common\base\BaseActiveRecord;
use DomainException;
use yii\helpers\ArrayHelper;
use yii\validators\DateValidator;

final class RegistrationDetails
{
    private const SECTIONS = [
        'school' => [
            'Sekolah asal', ApplicantAlmamater::class, ['educational_stage_id', 'title'], ['educational_stage_id'],
            ['national_school_principal_number', 'school_status', 'national_registration_number',
                'school_registration_number', 'tuition_payer', 'study_time_length', 'date_graduation',
                'certificate_serial_number', 'examination_serial_number', 'examination_card_number',
                'address_street', 'address_village', 'address_sub_district', 'address_city', 'address_province',
                'residence_id', 'transportation_id', 'distance', 'phone_number', 'description'],
        ],
        'family' => [
            'Keluarga', ApplicantFamily::class, ['family_type', 'title'], ['family_type'],
            ['identity_number', 'birth_place', 'date_birth', 'religion_id', 'citizenship_status',
                'educational_stage_id', 'occupation_id', 'income_id', 'address_street', 'address_village',
                'address_sub_district', 'address_city', 'address_province', 'phone_number', 'description'],
        ],
        'grade' => ['Nilai', ApplicantGrade::class, ['semester_id', 'course_id', 'grade'], ['semester_id', 'course_id'], []],
        'document' => ['Dokumen', ApplicantDocument::class, ['document_id'], ['document_id'], []],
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

    private const CHOICES = [
        'family_type' => [1 => 'Ayah', 2 => 'Ibu', 3 => 'Wali'],
        'citizenship_status' => [Applicant::CITIZENSHIP_STATUS_WNI => 'Indonesia', Applicant::CITIZENSHIP_STATUS_WNA => 'Asing'],
        'school_status' => [1 => 'Negeri', 2 => 'Swasta', 3 => 'MTsN', 4 => 'MTsS'],
        'tuition_payer' => [1 => 'Ayah', 2 => 'Ibu', 3 => 'Ayah dan Ibu', 4 => 'Wali', 5 => 'Mandiri'],
    ];

    public const DATE_FIELDS = ['date_birth', 'date_graduation'];

    public static function sections(): array
    {
        return array_map(static fn (array $section): string => $section[0], self::SECTIONS);
    }

    public function __construct(private readonly string $section)
    {
        if (!isset(self::SECTIONS[$section])) {
            throw new DomainException('Bagian pendaftaran tidak tersedia.');
        }
    }

    public function fields(): array
    {
        return array_merge($this->summaryFields(), self::SECTIONS[$this->section][4]);
    }

    public function summaryFields(): array
    {
        return self::SECTIONS[$this->section][2];
    }

    public function options(): array
    {
        $fields = array_flip($this->fields());
        $options = array_intersect_key(self::CHOICES, $fields);
        foreach (array_intersect_key(self::REFERENCES, $fields) as $field => $reference) {
            $order = $reference::getTableSchema()->getColumn('sequence') === null ? 'title' : 'sequence';
            $options[$field] = ArrayHelper::map($reference::find()->select(['id', 'title'])
                ->orderBy([$order => SORT_ASC, 'id' => SORT_ASC])->asArray()->all(), 'id', 'title');
        }
        return $options;
    }

    public function rows(Applicant $applicant): array
    {
        $class = self::SECTIONS[$this->section][1];
        return $class::find()->andWhere(['applicant_id' => $applicant->id])->orderBy('id')->all();
    }

    public function record(Applicant $applicant, ?int $id): ?BaseActiveRecord
    {
        $class = self::SECTIONS[$this->section][1];
        return $id === null
            ? new $class(['applicant_id' => $applicant->id, 'office_id' => $applicant->office_id, 'event_id' => $applicant->event_id])
            : $class::find()->byId($id)->andWhere(['applicant_id' => $applicant->id])->one();
    }

    public function validate(BaseActiveRecord $detail, array $input): bool
    {
        $fields = $this->fields();
        $detail->setAttributes(array_intersect_key($input, array_flip($fields)));
        $detail->validate($fields);
        [, , $required, $identity] = self::SECTIONS[$this->section];
        $options = $this->options();
        foreach ($required as $field) {
            $value = $detail->getAttribute($field);
            if ($value === null || (is_string($value) && trim($value) === '')) {
                $detail->addError($field, 'Kolom ini wajib diisi.');
            }
        }
        foreach ($options as $field => $values) {
            $value = $detail->getAttribute($field);
            if ($value !== null && (!is_scalar($value) || !array_key_exists((string) $value, $values))) {
                $detail->addError($field, 'Pilihan tidak tersedia.');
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
            $detail->addError('grade', 'Masukkan nilai nonnegatif dengan maksimal dua angka desimal.');
        }
        if (!$detail->hasErrors() && ($detail->isNewRecord || $detail->getDirtyAttributes($identity) !== [])
            && $detail::find()->andWhere(['applicant_id' => $detail->applicant_id] + $detail->getAttributes($identity))
                ->andFilterWhere(['<>', 'id', $detail->id])->exists()) {
            $detail->addError($identity[0], 'Data dengan pilihan ini sudah tersimpan.');
        }
        return !$detail->hasErrors();
    }
}
