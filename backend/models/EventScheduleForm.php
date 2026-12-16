<?php

namespace backend\models;

use common\models\Event;
use DateTimeImmutable;
use DateTimeZone;
use Yii;
use yii\base\Model;

final class EventScheduleForm extends Model
{
    public mixed $title = null;
    public mixed $date_start = null;
    public mixed $date_end = null;
    public mixed $is_open_registration = Event::IS_OPEN_REGISTRATION_DISABLED;

    public static function fromEvent(Event $event): self
    {
        return new self([
            'title' => $event->title,
            'date_start' => self::localDate($event->date_start),
            'date_end' => self::localDate($event->date_end),
            'is_open_registration' => $event->is_open_registration ?? Event::IS_OPEN_REGISTRATION_DISABLED,
        ]);
    }

    public function rules(): array
    {
        return [
            ['title', 'trim'],
            [['title', 'date_start', 'date_end', 'is_open_registration'], 'required'],
            ['title', 'string', 'max' => 200],
            [['date_start', 'date_end'], 'date', 'format' => 'php:Y-m-d', 'strictDateFormat' => true],
            ['date_end', 'compare', 'compareAttribute' => 'date_start', 'operator' => '>=', 'type' => 'string'],
            ['is_open_registration', 'in', 'range' => [Event::IS_OPEN_REGISTRATION_DISABLED, Event::IS_OPEN_REGISTRATION_ENABLED]],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'title' => Yii::t('backend', 'Event name'),
            'date_start' => Yii::t('backend', 'Start date (WIB)'),
            'date_end' => Yii::t('backend', 'End date (WIB)'),
            'is_open_registration' => Yii::t('backend', 'Registration'),
        ];
    }

    public function save(Event $event): bool
    {
        if (!$this->validate()) {
            return false;
        }
        $event->setAttributes($this->getAttributes(), false);
        if (!$event->save()) {
            $this->addErrors($event->getErrors());
            return false;
        }
        return true;
    }

    private static function localDate(?string $value): ?string
    {
        return $value === null ? null : (new DateTimeImmutable($value, new DateTimeZone('UTC')))
            ->setTimezone(new DateTimeZone('Asia/Jakarta'))->format('Y-m-d');
    }
}
