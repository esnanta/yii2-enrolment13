<?php

namespace common\models;

use common\base\BaseActiveRecord;
use common\behaviors\AuditBehavior;
use DomainException;
use Throwable;
use Yii;
use yii\db\StaleObjectException;
use yii\web\UploadedFile;

final class Registration
{
    public const FIELDS = [
        'title', 'nick_name', 'family_card_number', 'identity_number', 'birth_certificate_number',
        'date_birth', 'birth_place', 'gender_status', 'religion_id', 'citizenship_status',
        'email', 'phone_number', 'address_street', 'address_village', 'address_sub_district',
        'address_city', 'address_province', 'hobby', 'blood_type', 'height', 'weight', 'head_circle',
        'number_of_sibling', 'number_of_dependent', 'number_of_step_sibling', 'birth_order',
        'child_status', 'native_language', 'illness', 'disability', 'description',
    ];

    public const OPTIONAL_FIELDS = [
        'nick_name', 'birth_certificate_number', 'hobby', 'blood_type', 'illness', 'disability', 'description',
    ];

    public static function requiredBiodataFields(): array
    {
        return array_values(array_diff(self::FIELDS, self::OPTIONAL_FIELDS));
    }

    public static function owned(int $userId, int $id): ?Applicant
    {
        return Applicant::find()->byId($id)->andWhere(['user_id' => $userId])->one();
    }

    public static function requireDraft(Applicant $applicant): void
    {
        if ($applicant->isFinalized()) {
            throw new DomainException(Yii::t('common', 'This application is already finalized.'));
        }
    }

    /** @param callable(): bool $write */
    public static function writeAdministrativeDetail(BaseActiveRecord $detail, callable $write): bool
    {
        $attributes = $detail->getAttributes();
        $isNew = $detail->getIsNewRecord();
        $oldAttributes = $isNew ? null : $detail->getOldAttributes();
        try {
            return Event::withRegistrationLock(static fn (): bool => Applicant::getDb()->transaction(
                static function () use ($detail, $write, $isNew): bool {
                    // Check both owners when an edit moves a detail to another application.
                    $ids = array_filter(
                        [$detail->getOldAttribute('applicant_id'), $detail->getAttribute('applicant_id')],
                        static fn ($id): bool => is_scalar($id) && $id !== ''
                    );
                    $applicants = Applicant::find()->andWhere(['id' => $ids])->all();
                    foreach ($applicants as $applicant) {
                        self::requireDraft($applicant);
                    }

                    $version = $detail->verlock;
                    if (!$write()) {
                        return false;
                    }
                    if ($isNew || $detail->verlock !== $version) {
                        foreach ($applicants as $applicant) {
                            self::advanceVersion($applicant, AuditBehavior::currentActorId());
                        }
                    }
                    return true;
                }
            ));
        } catch (Throwable $exception) {
            $detail->setAttributes($attributes, false);
            $detail->setOldAttributes($oldAttributes);
            throw $exception;
        }
    }

    public static function forEvent(int $userId, int $eventId): ?Applicant
    {
        $entries = Applicant::find()->andWhere(['user_id' => $userId, 'event_id' => $eventId])->limit(2)->all();
        if (count($entries) > 1) {
            throw new DomainException('More than one registration exists for this account and event.');
        }
        return $entries[0] ?? null;
    }

    public static function canEdit(Applicant $applicant, ?Event $event): bool
    {
        return !$applicant->isFinalized() && $event?->isRegistrationOpen()
            && (int) $event->id === (int) $applicant->event_id;
    }

    public function start(User $owner, int $eventId, ?array $input = null, ?UploadedFile $file = null): Applicant
    {
        return Event::withRegistrationLock(function () use ($owner, $eventId, $input, $file): Applicant {
            $draft = Applicant::newForRegistration($owner);
            if ((int) $draft->event_id !== $eventId) {
                throw new DomainException('The active event has changed. Reload registration.');
            }
            $existing = self::forEvent((int) $owner->id, $eventId);
            if ($existing !== null) {
                if ($input !== null) {
                    throw new DomainException(Yii::t('frontend', 'A registration already exists for this event.'));
                }
                return $existing;
            }
            if ($input === null) {
                return $draft;
            }
            $draft->scenario = Applicant::SCENARIO_REGISTRATION;
            $draft->setAttributes(array_intersect_key($input, array_flip(self::FIELDS)));
            $offices = Office::find()->select('id')->limit(2)->column();
            $draft->office_id = count($offices) === 1 ? $offices[0] : null;
            return $this->persistBiodata($draft, $file, true);
        });
    }

    public function updateDraft(int $userId, int $id, int $version, array $input, ?UploadedFile $file = null): Applicant
    {
        return Event::withRegistrationLock(function () use ($userId, $id, $version, $input, $file): Applicant {
            $applicant = $this->editable($userId, $id, $version);
            if (array_key_exists('event_id', $input) && (!is_scalar($input['event_id'])
                || (string) $input['event_id'] !== (string) $applicant->event_id)) {
                throw new DomainException(Yii::t('frontend', 'The selected event is unavailable.'));
            }
            $applicant->scenario = Applicant::SCENARIO_REGISTRATION;
            $applicant->setAttributes(array_intersect_key($input, array_flip(self::FIELDS)));
            return $this->persistBiodata($applicant, $file, false);
        });
    }

    private function persistBiodata(Applicant $applicant, ?UploadedFile $file, bool $new): Applicant
    {
        if (!$applicant->validate($new ? null : self::FIELDS)) {
            return $applicant;
        }
        $storage = new RegistrationDocuments();
        $previous = $applicant->file_name;
        $path = null;
        if ($file !== null) {
            try {
                $path = $storage->storePortrait($file);
            } catch (DomainException $exception) {
                $applicant->addError('file_name', $exception->getMessage());
                return $applicant;
            }
            $applicant->file_name = $path;
        }
        $attributes = $applicant->getAttributes();
        $old = $applicant->getOldAttributes();
        $saved = false;
        try {
            Applicant::getDb()->transaction(static function () use ($applicant, $new, $path): void {
                $fields = $path === null ? self::FIELDS : array_merge(self::FIELDS, ['file_name']);
                if (!$applicant->save(false, $new ? null : $fields)) {
                    throw new DomainException(Yii::t('frontend', 'Registration details could not be saved.'));
                }
                if ($new) {
                    ApplicantFamily::initializeFor($applicant);
                    ApplicantAlmamater::initializeFor($applicant);
                    ApplicantGrade::initializeFor($applicant);
                }
            });
            $saved = true;
        } finally {
            if (!$saved) {
                $applicant->setAttributes($attributes, false);
                $applicant->setOldAttributes($old);
                $applicant->file_name = $previous;
            }
            if ($path !== null) {
                if (!$saved) {
                    $storage->removeUnused($path);
                } elseif (RegistrationDocuments::isPortrait($previous)) {
                    $storage->removeUnused($previous);
                }
            }
        }
        return $applicant;
    }

    public function savePortrait(int $userId, int $id, int $version, ?UploadedFile $file): Applicant
    {
        return Event::withRegistrationLock(function () use ($userId, $id, $version, $file): Applicant {
            $applicant = $this->editable($userId, $id, $version);
            if ($file === null) {
                $applicant->addError('file_name', Yii::t('frontend', 'Select a photo to upload.'));
                return $applicant;
            }

            $storage = new RegistrationDocuments();
            try {
                $path = $storage->storePortrait($file);
            } catch (DomainException $exception) {
                $applicant->addError('file_name', $exception->getMessage());
                return $applicant;
            }
            $previous = $applicant->file_name;
            $applicant->file_name = $path;
            $saved = false;
            try {
                $saved = $applicant->update(true, ['file_name']) === 1;
                if (!$saved && !$applicant->hasErrors()) {
                    throw new DomainException(Yii::t('frontend', 'The photo could not be saved.'));
                }
            } finally {
                if (!$saved) {
                    $applicant->file_name = $previous;
                }
                if (!$saved || RegistrationDocuments::isPortrait($previous)) {
                    $storage->removeUnused($saved ? $previous : $path);
                }
            }
            return $applicant;
        });
    }

    /** @param callable(Applicant): BaseActiveRecord $operation */
    public function changeDetails(int $userId, int $id, int $version, callable $operation): BaseActiveRecord
    {
        return Event::withRegistrationLock(function () use ($userId, $id, $version, $operation): BaseActiveRecord {
            return Applicant::getDb()->transaction(function () use ($userId, $id, $version, $operation): BaseActiveRecord {
                $applicant = $this->editable($userId, $id, $version);
                $result = $operation($applicant);
                if ($result->hasErrors()) {
                    return $result;
                }
                self::advanceVersion($applicant, $userId);
                return $result;
            });
        });
    }

    public function initializeGrades(int $userId, int $id, int $version): int
    {
        return Event::withRegistrationLock(function () use ($userId, $id, $version): int {
            return Applicant::getDb()->transaction(function () use ($userId, $id, $version): int {
                $applicant = $this->editable($userId, $id, $version);
                $inserted = ApplicantGrade::initializeFor($applicant);
                if ($inserted > 0) {
                    self::advanceVersion($applicant, $userId);
                }
                return $inserted;
            });
        });
    }

    public function finalize(int $userId, int $id, int $version): Applicant
    {
        return Event::withRegistrationLock(function () use ($userId, $id, $version): Applicant {
            return Applicant::getDb()->transaction(function () use ($userId, $id, $version): Applicant {
                $applicant = $this->editable($userId, $id, $version);
                $applicant->scenario = Applicant::SCENARIO_REGISTRATION;
                $applicant->validate(self::FIELDS);
                foreach (['title', 'date_birth', 'phone_number'] as $field) {
                    if (trim((string) $applicant->$field) === '') {
                        $applicant->addError($field, \Yii::t('frontend', '{field} is required before finalizing.', [
                            'field' => $applicant->getAttributeLabel($field),
                        ]));
                    }
                }
                if (!(new RegistrationDocuments())->hasPortrait($applicant->file_name)) {
                    $applicant->addError('file_name', Yii::t('frontend', 'Upload a photo before finalizing.'));
                }
                if (!RegistrationDetails::completeness($applicant)['complete']) {
                    $applicant->addError('title', Yii::t('frontend', 'Complete all required registration data before finalizing.'));
                }
                if ($applicant->hasErrors()) {
                    return $applicant;
                }

                $applicant->final_status = Applicant::FINAL_STATUS_YES;
                $applicant->date_final = gmdate('Y-m-d H:i:s');
                if (!$applicant->save(true, ['record_number', 'final_status', 'date_final'])) {
                    throw new DomainException('The application could not be finalized.');
                }
                return $applicant;
            });
        });
    }

    private function editable(int $userId, int $id, int $version): Applicant
    {
        $applicant = self::owned($userId, $id);
        if ($applicant === null || !$applicant->matchesLockVersion($version)) {
            throw new StaleObjectException('This draft changed after it was opened.');
        }
        self::requireDraft($applicant);
        $event = Event::findCurrent();
        if (!self::canEdit($applicant, $event)) {
            throw new DomainException('Registration is closed for this draft.');
        }
        return $applicant;
    }

    private static function advanceVersion(Applicant $applicant, ?int $actorId): void
    {
        $version = (int) $applicant->verlock;
        if ($version === PHP_INT_MAX || Applicant::updateAll([
            'verlock' => $version + 1,
            'updated_at' => gmdate('Y-m-d H:i:s'),
            'updated_by' => $actorId,
        ], ['id' => $applicant->id, 'verlock' => $version, 'is_deleted' => 0]) !== 1) {
            throw new StaleObjectException('This draft changed after it was opened.');
        }
    }
}
