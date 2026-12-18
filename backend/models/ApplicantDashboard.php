<?php

namespace backend\models;

use common\base\BaseQuery;
use common\models\Applicant;
use common\models\Event;
use DateTimeImmutable;
use DateTimeZone;
use yii\db\Expression;

final class ApplicantDashboard
{
    private readonly BaseQuery $applicants;

    public function __construct(private readonly ?Event $event)
    {
        $this->applicants = Applicant::find()->andFilterWhere(['event_id' => $event?->id]);
    }

    public function counts(): array
    {
        $totals = (clone $this->applicants)->select([
            'received' => new Expression('COUNT(*)'),
            'finalized' => new Expression('SUM(CASE WHEN [[final_status]] = :final THEN 1 ELSE 0 END)'),
            'pending' => new Expression('SUM(CASE WHEN [[approval_status]] = :pending THEN 1 ELSE 0 END)'),
            'approved' => new Expression('SUM(CASE WHEN [[approval_status]] = :approved THEN 1 ELSE 0 END)'),
        ])->addParams([
            ':final' => Applicant::FINAL_STATUS_YES,
            ':pending' => Applicant::APPROVAL_STATUS_UNCONFIRM,
            ':approved' => Applicant::APPROVAL_STATUS_APPROVE,
        ])->asArray()->one();

        return array_map('intval', $totals);
    }

    /** @return array{from: string, to: string, days: array<string, array{received: int, finalized: int}>} */
    public function activity(): array
    {
        $jakarta = new DateTimeZone('Asia/Jakarta');
        $utc = new DateTimeZone('UTC');
        $today = new DateTimeImmutable('today', $jakarta);

        if ($this->event?->date_start && $this->event->date_end && $this->event->date_start <= $this->event->date_end) {
            $start = (new DateTimeImmutable($this->event->date_start, $utc))->setTimezone($jakarta)->setTime(0, 0);
            $end = (new DateTimeImmutable($this->event->date_end, $utc))->setTimezone($jakarta)->setTime(0, 0);
        } else {
            $start = $today->modify('-29 days');
            $end = $today;
        }

        $from = $start->setTimezone($utc)->format('Y-m-d H:i:s');
        $until = $end->modify('+1 day')->setTimezone($utc)->format('Y-m-d H:i:s');
        $days = [];
        foreach (['received' => 'created_at', 'finalized' => 'date_final'] as $key => $column) {
            $query = (clone $this->applicants)->andWhere(['>=', $column, $from])->andWhere(['<', $column, $until]);
            if ($key === 'finalized') {
                $query->andWhere(['final_status' => Applicant::FINAL_STATUS_YES]);
            }
            $rows = $query->select([
                'day' => new Expression("DATE(CONVERT_TZ([[$column]], '+00:00', '+07:00'))"),
                'total' => new Expression('COUNT(*)'),
            ])->groupBy('day')->asArray()->all();

            foreach ($rows as $row) {
                $day = $row['day'];
                $days[$day] ??= ['received' => 0, 'finalized' => 0];
                $days[$day][$key] = (int) $row['total'];
            }
        }
        ksort($days);

        return ['from' => $start->format('Y-m-d'), 'to' => $end->format('Y-m-d'), 'days' => $days];
    }
}
