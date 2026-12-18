<?php

namespace backend\models\search;

use common\models\Event;
use DateTimeImmutable;
use DateTimeZone;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class EventSearch extends Model
{
    public mixed $id = null;
    public mixed $title = null;
    public mixed $location = null;
    public mixed $content = null;
    public mixed $description = null;
    public mixed $is_active = null;
    public mixed $is_open_registration = null;
    public mixed $is_using_comingsoon = null;
    public mixed $date_start_range = null;
    public mixed $date_end_range = null;

    public function rules(): array
    {
        return [
            ['id', 'integer'],
            [['title', 'location', 'content', 'description'], 'string'],
            ['is_active', 'in', 'range' => [Event::IS_ACTIVE_DISABLED, Event::IS_ACTIVE_ENABLED]],
            ['is_open_registration', 'in', 'range' => [
                Event::IS_OPEN_REGISTRATION_DISABLED, Event::IS_OPEN_REGISTRATION_ENABLED,
            ]],
            ['is_using_comingsoon', 'in', 'range' => [
                Event::IS_USING_COMINGSOON_DISABLED, Event::IS_USING_COMINGSOON_ENABLED,
            ]],
            [['date_start_range', 'date_end_range'], 'validateDateRange',
                'isEmpty' => static fn (mixed $value): bool => $value === null || $value === ''],
        ];
    }

    public function search(array $params): ActiveDataProvider
    {
        $query = Event::find();
        $provider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'attributes' => ['id', 'title', 'location', 'date_start', 'date_end', 'created_at'],
                'defaultOrder' => ['created_at' => SORT_DESC, 'id' => SORT_DESC],
            ],
        ]);

        if (!$this->load($params)) {
            return $provider;
        }
        if (!$this->validate()) {
            $query->andWhere('0=1');
            return $provider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'is_active' => $this->is_active,
            'is_open_registration' => $this->is_open_registration,
            'is_using_comingsoon' => $this->is_using_comingsoon,
        ]);
        foreach (['title', 'location', 'content', 'description'] as $attribute) {
            $query->andFilterWhere(['like', $attribute, $this->$attribute]);
        }
        foreach (['date_start', 'date_end'] as $column) {
            $range = self::parseDateRange($this->{$column . '_range'});
            if ($range !== null) {
                [$start, $end] = $range;
                $query->andWhere(['>=', $column, $start])->andWhere(['<', $column, $end]);
            }
        }
        return $provider;
    }

    public function validateDateRange(string $attribute): void
    {
        if (self::parseDateRange($this->$attribute) === null) {
            $this->addError($attribute, 'Enter an ordered date range in DD-MM-YYYY - DD-MM-YYYY format.');
        }
    }

    /** @return array{string, string}|null Inclusive Jakarta dates expressed as half-open UTC bounds. */
    private static function parseDateRange(mixed $value): ?array
    {
        if (!is_string($value) || !preg_match('/^(\d{2}-\d{2}-\d{4}) - (\d{2}-\d{2}-\d{4})$/D', $value, $dates)) {
            return null;
        }

        $local = new DateTimeZone('Asia/Jakarta');
        $start = DateTimeImmutable::createFromFormat('!d-m-Y', $dates[1], $local);
        $end = DateTimeImmutable::createFromFormat('!d-m-Y', $dates[2], $local);
        if ($start === false || $end === false || $start->format('d-m-Y') !== $dates[1]
            || $end->format('d-m-Y') !== $dates[2] || $start > $end) {
            return null;
        }

        $utc = new DateTimeZone('UTC');
        return [
            $start->setTimezone($utc)->format('Y-m-d H:i:s'),
            $end->modify('+1 day')->setTimezone($utc)->format('Y-m-d H:i:s'),
        ];
    }
}
