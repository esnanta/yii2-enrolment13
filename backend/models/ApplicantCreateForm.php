<?php

namespace backend\models;

use common\models\Applicant;
use common\models\Event;
use Yii;
use yii\base\Model;

class ApplicantCreateForm extends Model
{
    public mixed $title = null;
    public mixed $event_id = null;
    public mixed $email = null;
    public mixed $phone_number = null;
    public mixed $date_birth = null;

    public function rules(): array
    {
        $isEmpty = static fn (mixed $value): bool => $value === null || $value === '';
        return [
            [['title', 'email', 'phone_number'], 'trim'],
            ['title', 'required'],
            [['title', 'email'], 'string', 'max' => 100, 'isEmpty' => $isEmpty],
            ['email', 'email'],
            ['phone_number', 'string', 'max' => 50, 'isEmpty' => $isEmpty],
            ['event_id', 'integer', 'min' => 1, 'isEmpty' => $isEmpty],
            ['event_id', 'exist', 'targetClass' => Event::class, 'targetAttribute' => 'id'],
            ['date_birth', 'date', 'format' => 'php:Y-m-d', 'strictDateFormat' => true, 'isEmpty' => $isEmpty],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'title' => Yii::t('backend', 'Name'),
            'event_id' => Yii::t('backend', 'Event'),
            'email' => Yii::t('backend', 'Email'),
            'phone_number' => Yii::t('backend', 'Phone number'),
            'date_birth' => Yii::t('backend', 'Date of birth'),
        ];
    }

    public function save(): ?Applicant
    {
        if ($this->event_id === null || $this->event_id === '') {
            return $this->saveDraft();
        }
        return Event::withRegistrationLock($this->saveDraft(...));
    }

    private function saveDraft(): ?Applicant
    {
        if (!$this->validate()) {
            return null;
        }

        $applicant = new Applicant([
            'title' => $this->title,
            'event_id' => $this->event_id === '' ? null : $this->event_id,
            'email' => $this->email,
            'phone_number' => $this->phone_number,
            'date_birth' => $this->date_birth,
        ]);
        if (!$applicant->save()) {
            $this->addErrors($applicant->getErrors());
            return null;
        }

        return $applicant;
    }
}
