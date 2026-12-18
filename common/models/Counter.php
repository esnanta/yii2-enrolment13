<?php

namespace common\models;

use common\models\base\Counter as BaseCounter;
use DateTimeImmutable;
use DateTimeInterface;
use DateTimeZone;
use DomainException;
use yii\mutex\MysqlMutex;

class Counter extends BaseCounter
{
    private const MAX_SEQUENCE = 2147483647;

    public static function getSerialNumber(string $prefix, ?DateTimeInterface $at = null): string
    {
        $time = $at === null ? new DateTimeImmutable() : DateTimeImmutable::createFromInterface($at);
        $id = $prefix . $time->setTimezone(new DateTimeZone('Asia/Jakarta'))->format('y');
        if (!preg_match('/^[A-Z0-9]{1,6}$/D', $prefix)) {
            throw new DomainException('Invalid registration number prefix.');
        }

        $db = static::getDb();
        $mutex = new MysqlMutex(['db' => $db]);
        $lock = $db->schema->getRawTableName(static::tableName()) . ':' . $id;
        // Serialize creation even when there is no row to lock yet.
        if (!$mutex->acquire($lock, 5)) {
            throw new DomainException('The registration number sequence is busy.');
        }
        try {
            return $db->transaction(static fn (): string => static::allocate($id));
        } finally {
            $mutex->release($lock);
        }
    }

    private static function allocate(string $id): string
    {
        // A current read waits for a previous Applicant transaction to commit or roll back.
        $row = static::findBySql('SELECT * FROM {{%counter}} WHERE [[id]] = :id FOR UPDATE', [
            ':id' => $id,
        ])->withDeleted()->one();
        if ($row === null) {
            $row = new static(['id' => $id]);
            $sequence = 0;
        } else {
            if ($row->is_deleted || $row->counter === null || $row->counter < 1) {
                throw new DomainException('The registration number sequence is unavailable.');
            }
            $sequence = (int) $row->counter;
        }

        do {
            if ($sequence >= self::MAX_SEQUENCE) {
                throw new DomainException('The registration number sequence is exhausted.');
            }
            $number = $id . sprintf('%05d', ++$sequence);
            if (strlen($number) > 15) {
                throw new DomainException('The registration number exceeds the column capacity.');
            }
        } while (Applicant::find()->withDeleted()->andWhere(['record_number' => $number])->exists());

        $row->counter = $sequence;
        if (!$row->save()) {
            throw new DomainException('A registration number could not be assigned.');
        }
        return $number;
    }
}
