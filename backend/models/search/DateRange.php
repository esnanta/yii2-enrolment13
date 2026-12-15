<?php

namespace backend\models\search;

use DateTimeImmutable;
use DateTimeZone;
use yii\base\Model;
use yii\db\QueryInterface;

/** Applies inclusive calendar days to date columns or timestamps stored in UTC. */
final class DateRange
{
    public static function rules(string $column): array
    {
        $from = $column . '_from';
        $to = $column . '_to';
        return [
            [[$from, $to], 'date', 'format' => 'php:Y-m-d', 'strictDateFormat' => true,
                'isEmpty' => static fn (mixed $value): bool => $value === null || $value === ''],
            [$to, 'compare', 'compareAttribute' => $from, 'operator' => '>=', 'type' => 'string',
                'when' => static fn (Model $model): bool => $model->$from !== null && $model->$from !== ''
                    && !$model->hasErrors($from)],
        ];
    }

    public static function apply(QueryInterface $query, string $column, ?string $from, ?string $to, bool $timestamp): void
    {
        if ($from !== null && $from !== '') {
            $query->andWhere(['>=', $column, $timestamp ? self::utcBoundary($from) : $from]);
        }
        if ($to !== null && $to !== '') {
            $query->andWhere($timestamp
                ? ['<', $column, self::utcBoundary($to, true)]
                : ['<=', $column, $to]);
        }
    }

    private static function utcBoundary(string $day, bool $nextDay = false): string
    {
        $date = new DateTimeImmutable($day, new DateTimeZone('Asia/Jakarta'));
        return ($nextDay ? $date->modify('+1 day') : $date)
            ->setTimezone(new DateTimeZone('UTC'))->format('Y-m-d H:i:s');
    }
}
