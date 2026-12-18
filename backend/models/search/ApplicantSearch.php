<?php

namespace backend\models\search;

use common\models\Applicant;
use DateTimeImmutable;
use DateTimeZone;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class ApplicantSearch extends Model
{
    private const INTEGER_FILTERS = [
        'id', 'office_id', 'event_id', 'user_id', 'gender_status', 'religion_id', 'citizenship_status',
        'blood_type', 'height', 'weight', 'child_status', 'final_status', 'approval_status', 'approved_by',
        'number_of_sibling', 'number_of_dependent', 'number_of_step_sibling', 'birth_order',
    ];

    private const TEXT_FILTERS = [
        'record_number', 'identity_number', 'birth_certificate_number', 'title', 'nick_name', 'email',
        'birth_place', 'address_street', 'address_village', 'address_sub_district', 'address_city',
        'address_province', 'phone_number', 'hobby', 'native_language', 'illness', 'disability', 'description',
    ];

    private const DATE_FILTERS = ['date_birth', 'date_final', 'date_approval'];

    public mixed $id = null;
    public mixed $office_id = null;
    public mixed $event_id = null;
    public mixed $user_id = null;
    public mixed $gender_status = null;
    public mixed $religion_id = null;
    public mixed $citizenship_status = null;
    public mixed $blood_type = null;
    public mixed $height = null;
    public mixed $weight = null;
    public mixed $child_status = null;
    public mixed $final_status = null;
    public mixed $approval_status = null;
    public mixed $approved_by = null;
    public mixed $number_of_sibling = null;
    public mixed $number_of_dependent = null;
    public mixed $number_of_step_sibling = null;
    public mixed $birth_order = null;
    public mixed $record_number = null;
    public mixed $identity_number = null;
    public mixed $birth_certificate_number = null;
    public mixed $title = null;
    public mixed $nick_name = null;
    public mixed $email = null;
    public mixed $birth_place = null;
    public mixed $address_street = null;
    public mixed $address_village = null;
    public mixed $address_sub_district = null;
    public mixed $address_city = null;
    public mixed $address_province = null;
    public mixed $phone_number = null;
    public mixed $hobby = null;
    public mixed $native_language = null;
    public mixed $illness = null;
    public mixed $disability = null;
    public mixed $description = null;
    public mixed $date_birth = null;
    public mixed $date_final = null;
    public mixed $date_approval = null;
    public mixed $user_email = null;

    public function rules(): array
    {
        $isEmpty = static fn (mixed $value): bool => $value === null || $value === '';
        return [
            [self::INTEGER_FILTERS, 'integer', 'isEmpty' => $isEmpty],
            [[...self::TEXT_FILTERS, 'user_email'], 'string', 'isEmpty' => $isEmpty],
            [self::DATE_FILTERS, 'date', 'format' => 'php:Y-m-d', 'strictDateFormat' => true, 'isEmpty' => $isEmpty],
        ];
    }

    /** Restrict the listing to a caller-selected event when an event ID is supplied. */
    public function search(array $params, ?int $eventId = null): ActiveDataProvider
    {
        $query = Applicant::find()->alias('applicant');
        if ($eventId !== null) {
            $query->andWhere(['applicant.event_id' => $eventId]);
        }

        $sort = [];
        foreach (['id', 'record_number', 'title', 'email', 'phone_number', 'address_city', 'final_status',
            'approval_status', 'created_at'] as $column) {
            $sort[$column] = [
                'asc' => ['applicant.' . $column => SORT_ASC],
                'desc' => ['applicant.' . $column => SORT_DESC],
            ];
        }
        $provider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['attributes' => $sort, 'defaultOrder' => ['created_at' => SORT_DESC, 'id' => SORT_DESC]],
        ]);

        if (!$this->load($params)) {
            return $provider;
        }
        if (!$this->validate()) {
            $query->andWhere('0=1');
            return $provider;
        }

        foreach (self::INTEGER_FILTERS as $column) {
            $query->andFilterWhere(['applicant.' . $column => $this->$column]);
        }
        foreach (self::TEXT_FILTERS as $column) {
            $query->andFilterWhere(['like', 'applicant.' . $column, $this->$column]);
        }
        foreach (self::DATE_FILTERS as $column) {
            if ($this->$column === null || trim($this->$column) === '') {
                continue;
            }

            $utc = new DateTimeZone('UTC');
            $zone = $column === 'date_birth' ? $utc : new DateTimeZone('Asia/Jakarta');
            $day = new DateTimeImmutable($this->$column, $zone);
            $query->andWhere(['>=', 'applicant.' . $column, $day->setTimezone($utc)->format('Y-m-d H:i:s')])
                ->andWhere(['<', 'applicant.' . $column, $day->modify('+1 day')->setTimezone($utc)->format('Y-m-d H:i:s')]);
        }

        if ($this->user_email !== null && trim($this->user_email) !== '') {
            $query->innerJoinWith(['user account'], false)->andWhere(['like', 'account.email', $this->user_email]);
        }
        return $provider;
    }
}
