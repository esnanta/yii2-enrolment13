<?php

namespace common\models;

use common\models\base\Applicant as BaseApplicant;
use DateTimeInterface;
use DomainException;
use yii\db\StaleObjectException;

class Applicant extends BaseApplicant
{
    public const SCENARIO_ADMIN_EDIT = 'adminEdit';
    public const SCENARIO_REGISTRATION = 'registration';
    public const GENDER_STATUS_MALE = 1;
    public const GENDER_STATUS_FEMALE = 2;
    public const BLOOD_TYPE_A = 1;
    public const BLOOD_TYPE_B = 2;
    public const BLOOD_TYPE_AB = 3;
    public const BLOOD_TYPE_O = 4;
    public const CHILD_STATUS_BIOLOGICAL = 1;
    public const CHILD_STATUS_STEP = 2;
    public const CHILD_STATUS_ADOPTED = 3;
    public const CITIZENSHIP_STATUS_WNI = 1;
    public const CITIZENSHIP_STATUS_WNA = 2;
    public const FINAL_STATUS_NO = 1;
    public const FINAL_STATUS_YES = 2;
    public const APPROVAL_STATUS_UNCONFIRM = 1;
    public const APPROVAL_STATUS_APPROVE = 2;
    public const APPROVAL_STATUS_REJECT = 3;

    public function init(): void
    {
        parent::init();
        $this->final_status = self::FINAL_STATUS_NO;
        $this->approval_status = self::APPROVAL_STATUS_UNCONFIRM;
    }

    public function rules(): array
    {
        return array_merge(parent::rules(), [
            ['title', 'trim', 'on' => self::SCENARIO_ADMIN_EDIT],
            ['title', 'required', 'on' => self::SCENARIO_ADMIN_EDIT],
            ['email', 'email', 'on' => [self::SCENARIO_ADMIN_EDIT, self::SCENARIO_REGISTRATION]],
            ['title', 'trim', 'on' => self::SCENARIO_REGISTRATION],
            ['title', 'required', 'on' => self::SCENARIO_REGISTRATION],
            [['height', 'weight', 'head_circle', 'birth_order'], 'integer', 'min' => 1,
                'on' => self::SCENARIO_REGISTRATION],
            [['number_of_sibling', 'number_of_step_sibling', 'number_of_dependent'], 'integer', 'min' => 0,
                'on' => self::SCENARIO_REGISTRATION],
            ['gender_status', 'in', 'range' => [self::GENDER_STATUS_MALE, self::GENDER_STATUS_FEMALE]],
            ['blood_type', 'in', 'range' => [self::BLOOD_TYPE_A, self::BLOOD_TYPE_B, self::BLOOD_TYPE_AB, self::BLOOD_TYPE_O]],
            ['child_status', 'in', 'range' => [self::CHILD_STATUS_BIOLOGICAL, self::CHILD_STATUS_STEP, self::CHILD_STATUS_ADOPTED]],
            ['citizenship_status', 'in', 'range' => [self::CITIZENSHIP_STATUS_WNI, self::CITIZENSHIP_STATUS_WNA]],
            ['final_status', 'in', 'range' => [self::FINAL_STATUS_NO, self::FINAL_STATUS_YES]],
            ['approval_status', 'in', 'range' => [
                self::APPROVAL_STATUS_UNCONFIRM, self::APPROVAL_STATUS_APPROVE, self::APPROVAL_STATUS_REJECT,
            ]],
            ['date_birth', 'filter', 'filter' => static function ($value) {
                if (is_string($value) && preg_match('/^\d{4}-\d{2}-\d{2}$/D', $value)) {
                    return $value . ' 12:00:00';
                }
                return $value;
            }, 'skipOnEmpty' => true],
            ['date_birth', 'datetime', 'format' => 'php:Y-m-d H:i:s', 'timeZone' => 'UTC'],
        ]);
    }

    public function scenarios(): array
    {
        return array_replace(parent::scenarios(), [
            self::SCENARIO_REGISTRATION => parent::scenarios()[self::SCENARIO_DEFAULT],
            self::SCENARIO_ADMIN_EDIT => [
                'title', 'nick_name', 'identity_number', 'gender_status', 'birth_place', 'date_birth',
                'email', 'phone_number', 'religion_id', 'citizenship_status',
                'address_street', 'address_village', 'address_sub_district', 'address_city', 'address_province',
            ],
        ]);
    }

    public function safeAttributes(): array
    {
        return array_values(array_diff(parent::safeAttributes(), [
            'event_id', 'user_id', 'record_number', 'file_name', 'final_status', 'date_final',
            'approval_status', 'approved_by', 'date_approval',
        ]));
    }

    public static function newForRegistration(User $owner, ?DateTimeInterface $at = null): self
    {
        if ($owner->getIsNewRecord() || (int) $owner->status !== User::STATUS_ACTIVE) {
            throw new DomainException('Registration requires an active user account.');
        }

        $event = Event::findCurrent();
        if ($event === null || !$event->isRegistrationOpen($at)) {
            throw new DomainException('Registration is closed.');
        }

        return new static(['user_id' => $owner->id, 'event_id' => $event->id, 'email' => $owner->email]);
    }

    public function transactions(): array
    {
        return array_fill_keys(array_keys($this->scenarios()), self::OP_INSERT | self::OP_UPDATE);
    }

    protected function insertInternal($attributes = null)
    {
        return $this->persistWithNumber(true, $attributes);
    }

    protected function updateInternal($attributes = null)
    {
        return $this->persistWithNumber(false, $attributes);
    }

    private function persistWithNumber(bool $insert, ?array $attributes): bool|int
    {
        // BaseActiveRecord selects audit columns from dirty attributes before calling beforeSave().
        if (($attributes !== null && !in_array('record_number', $attributes, true))
            || trim((string) $this->record_number) !== '') {
            return $insert ? parent::insertInternal($attributes) : parent::updateInternal($attributes);
        }

        $old = $insert ? null : $this->getOldAttributes();
        if (!$insert) {
            // A partial insert or SELECT may leave the persisted number unknown.
            $number = array_key_exists('record_number', $old)
                ? $old['record_number']
                : static::find()->withDeleted()->byId($this->getOldPrimaryKey())->select('record_number')->scalar();
            if (trim((string) $number) !== '') {
                $this->record_number = $number;
                return parent::updateInternal($attributes);
            }
        }

        $previous = $this->getAttributes();
        $saved = false;
        try {
            $this->record_number = Counter::getSerialNumber('MBA');
            $saved = $insert ? parent::insertInternal($attributes) : parent::updateInternal($attributes);
            return $saved;
        } finally {
            if (!$saved) {
                $this->setAttributes($previous, false);
                $this->setOldAttributes($old);
            }
        }
    }

    public function isFinalized(): bool
    {
        return (int) $this->final_status === self::FINAL_STATUS_YES;
    }

    public function setFinalized(bool $finalized, int|string $expectedVersion, ?DateTimeInterface $at = null): bool
    {
        return $this->saveWorkflowAttributes([
            'final_status' => $finalized ? self::FINAL_STATUS_YES : self::FINAL_STATUS_NO,
            'date_final' => $finalized ? gmdate('Y-m-d H:i:s', $at?->getTimestamp() ?? time()) : null,
        ], $expectedVersion);
    }

    public function setApprovalDecision(
        int $decision,
        int $actorId,
        int|string $expectedVersion,
        ?DateTimeInterface $at = null
    ): bool {
        if (!in_array($decision, [self::APPROVAL_STATUS_APPROVE, self::APPROVAL_STATUS_REJECT], true)) {
            throw new DomainException('Select an approval or rejection decision.');
        }

        return $this->saveWorkflowAttributes([
            'approval_status' => $decision,
            'approved_by' => $actorId,
            'date_approval' => gmdate('Y-m-d H:i:s', $at?->getTimestamp() ?? time()),
        ], $expectedVersion);
    }

    public function findPreviousSchool(string $level): ?ApplicantAlmamater
    {
        $stage = EducationalStage::findPreviousSchoolStage($level);
        if ($stage === null || $this->getIsNewRecord()) {
            return null;
        }

        $schools = $this->getApplicantAlmamaters()->andWhere(['educational_stage_id' => $stage->id])->limit(2)->all();
        if (count($schools) > 1) {
            throw new DomainException('The applicant has multiple schools for this level.');
        }

        return $schools[0] ?? null;
    }

    private function saveWorkflowAttributes(array $attributes, int|string $expectedVersion): bool
    {
        if (!$this->matchesLockVersion($expectedVersion) || (bool) $this->getOldAttribute('is_deleted')) {
            throw new StaleObjectException('The applicant version has changed.');
        }

        $names = array_keys($attributes);
        $previous = $this->getAttributes($names);
        $this->setAttributes($attributes, false);
        $saved = false;
        try {
            $saved = $this->update(true, $names) === 1;
            return $saved;
        } finally {
            if (!$saved) {
                $this->setAttributes($previous, false);
            }
        }
    }
}
