<?php

namespace common\models;

use common\models\base\Event as BaseEvent;
use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;
use DomainException;
use yii\db\Expression;
use yii\db\StaleObjectException;
use yii\mutex\MysqlMutex;

class Event extends BaseEvent
{
    public const IS_OPEN_REGISTRATION_DISABLED = 1;
    public const IS_OPEN_REGISTRATION_ENABLED = 2;
    public const IS_USING_COMINGSOON_DISABLED = 1;
    public const IS_USING_COMINGSOON_ENABLED = 2;
    public const IS_ACTIVE_DISABLED = 1;
    public const IS_ACTIVE_ENABLED = 2;

    private bool $changingActivation = false;

    public function init(): void
    {
        parent::init();
        $this->is_active = self::IS_ACTIVE_DISABLED;
        $this->view_counter = 0;
    }

    public function rules(): array
    {
        return array_merge(parent::rules(), [
            ['is_open_registration', 'in', 'range' => [self::IS_OPEN_REGISTRATION_DISABLED, self::IS_OPEN_REGISTRATION_ENABLED]],
            ['is_using_comingsoon', 'in', 'range' => [self::IS_USING_COMINGSOON_DISABLED, self::IS_USING_COMINGSOON_ENABLED]],
            ['is_active', 'in', 'range' => [self::IS_ACTIVE_DISABLED, self::IS_ACTIVE_ENABLED]],
            ['days_for_comingsoon', 'integer', 'min' => 0, 'max' => 30],
            [['date_start', 'date_end'], function ($attribute): void {
                $value = $this->$attribute;
                if (!is_string($value) || !preg_match('/^\d{4}-\d{2}-\d{2}$/D', $value)) {
                    return;
                }

                $date = DateTimeImmutable::createFromFormat('!Y-m-d', $value, new DateTimeZone('Asia/Jakarta'));
                if ($date !== false && $date->format('Y-m-d') === $value) {
                    $date = $attribute === 'date_end' ? $date->setTime(23, 59, 59) : $date;
                    $this->$attribute = $date->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i:s');
                }
            }],
            [['date_start', 'date_end'], 'datetime', 'format' => 'php:Y-m-d H:i:s', 'timeZone' => 'UTC',
                'strictDateFormat' => true],
            ['date_end', 'compare', 'compareAttribute' => 'date_start', 'operator' => '>=', 'type' => 'string',
                'when' => static fn (self $event): bool => $event->date_start !== null && $event->date_end !== null
                    && !$event->hasErrors('date_start')],
            ['date_start', 'compare', 'compareAttribute' => 'date_end', 'operator' => '<=', 'type' => 'string',
                'when' => static fn (self $event): bool => $event->date_start !== null && $event->date_end !== null
                    && !$event->hasErrors('date_end')],
        ]);
    }

    public function safeAttributes(): array
    {
        return array_values(array_diff(parent::safeAttributes(), ['is_active', 'view_counter']));
    }

    public static function findCurrent(): ?self
    {
        $events = static::find()->andWhere(['is_active' => self::IS_ACTIVE_ENABLED])->limit(2)->all();
        if (count($events) > 1) {
            throw new DomainException('Multiple active enrolment events were found.');
        }

        return $events[0] ?? null;
    }

    public static function findUpcomingRegistration(DateTimeInterface $at): ?self
    {
        return static::find()
            ->andWhere(['>', 'date_start', gmdate('Y-m-d H:i:s', $at->getTimestamp())])
            ->andWhere(['>=', 'date_end', new Expression('[[date_start]]')])
            ->andWhere(['or',
                ['is_using_comingsoon' => self::IS_USING_COMINGSOON_ENABLED],
                ['is_open_registration' => self::IS_OPEN_REGISTRATION_ENABLED],
            ])
            ->orderBy(['date_start' => SORT_ASC, 'id' => SORT_ASC])
            ->one();
    }

    public function isRegistrationOpen(?DateTimeInterface $at = null): bool
    {
        $now = gmdate('Y-m-d H:i:s', $at?->getTimestamp() ?? time());
        return (int) $this->is_active === self::IS_ACTIVE_ENABLED
            && (int) $this->is_open_registration === self::IS_OPEN_REGISTRATION_ENABLED
            && !(bool) $this->is_deleted
            && $this->date_start !== null && $this->date_end !== null
            && $this->date_start <= $now && $now <= $this->date_end;
    }

    public function activate(int|string $expectedVersion): bool
    {
        return $this->changeActivation(self::IS_ACTIVE_ENABLED, $expectedVersion);
    }

    public function deactivate(int|string $expectedVersion): bool
    {
        return $this->changeActivation(self::IS_ACTIVE_DISABLED, $expectedVersion);
    }

    public function beforeSave($insert)
    {
        if (!$this->changingActivation && $this->isAttributeChanged('is_active', false)
            && (!$insert || (int) $this->is_active !== self::IS_ACTIVE_DISABLED)) {
            $this->addError('is_active', 'Use the event activation operation to change this status.');
            return false;
        }

        return parent::beforeSave($insert);
    }

    public function softDelete(): bool
    {
        if ($this->getIsNewRecord() || (int) $this->getOldAttribute('is_active') === self::IS_ACTIVE_ENABLED) {
            return false;
        }

        return static::withRegistrationLock(fn (): bool => !$this->hasApplicants() && parent::softDelete());
    }

    public function hasApplicants(): bool
    {
        return $this->getApplicants()->withDeleted()->exists();
    }

    public function restore(): bool
    {
        return (int) $this->getOldAttribute('is_active') !== self::IS_ACTIVE_ENABLED && parent::restore();
    }

    private function changeActivation(int $status, int|string $expectedVersion): bool
    {
        if (!$this->matchesLockVersion($expectedVersion)) {
            throw new StaleObjectException('The enrolment event version has changed.');
        }

        $db = static::getDb();
        if ($db->getTransaction() !== null) {
            throw new DomainException('Event activation requires its own transaction.');
        }

        $saved = static::withRegistrationLock(function () use ($db, $status, $expectedVersion): self {
            return $db->transaction(function () use ($status, $expectedVersion): self {
                $event = static::findOne($this->getOldPrimaryKey());
                if ($event === null || !$event->matchesLockVersion($expectedVersion)) {
                    throw new StaleObjectException('The enrolment event version has changed.');
                }

                if ($status === self::IS_ACTIVE_ENABLED) {
                    $previousEvents = static::find()->andWhere(['is_active' => self::IS_ACTIVE_ENABLED])
                        ->andWhere(['<>', 'id', $event->id])->all();
                    foreach ($previousEvents as $previous) {
                        $previous->saveActivation(self::IS_ACTIVE_DISABLED);
                    }
                }
                $event->saveActivation($status);
                return $event;
            });
        });

        foreach (['is_active', 'verlock', 'updated_at', 'updated_by'] as $attribute) {
            $this->setAttribute($attribute, $saved->$attribute);
            $this->setOldAttribute($attribute, $saved->$attribute);
        }

        return true;
    }

    /** Serialize event changes with writes that depend on an event being available. */
    public static function withRegistrationLock(callable $operation): mixed
    {
        $db = static::getDb();
        $mutex = new MysqlMutex(['db' => $db]);
        $lock = $db->schema->getRawTableName(static::tableName()) . ':activation';
        if (!$mutex->acquire($lock, 5)) {
            throw new DomainException('The current event is being changed. Try again.');
        }

        try {
            return $operation();
        } finally {
            $mutex->release($lock);
        }
    }

    private function saveActivation(int $status): void
    {
        if ((int) $this->is_active === $status) {
            return;
        }

        $this->is_active = $status;
        $this->changingActivation = true;
        try {
            if ($this->update(false, ['is_active']) !== 1) {
                throw new DomainException('Could not save the event activation status.');
            }
        } finally {
            $this->changingActivation = false;
        }
    }
}
