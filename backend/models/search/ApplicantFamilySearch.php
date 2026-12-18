<?php

namespace backend\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\ApplicantFamily;

/**
 * ApplicantFamilySearch represents the model behind the search form about `common\models\ApplicantFamily`.
 */
class ApplicantFamilySearch extends ApplicantFamily
{
    public mixed $date_birth_from = null;
    public mixed $date_birth_to = null;

    /**
     * @inheritdoc
     */
    public function rules(): array
    {
        return [
            [['office_id'], 'integer'],
            [['applicant_id'], 'integer'],
            [['event_id'], 'integer'],
            [['family_type'], 'integer'],
            [['title'], 'string'],
            [['identity_number'], 'string'],
            [['birth_place'], 'string'],
            ...DateRange::rules('date_birth'),
            [['religion_id'], 'integer'],
            [['educational_stage_id'], 'integer'],
            [['occupation_id'], 'integer'],
            [['income_id'], 'integer'],
            [['phone_number'], 'string'],
            [['citizenship_status'], 'integer'],
            [['address_street'], 'string'],
            [['address_village'], 'string'],
            [['address_sub_district'], 'string'],
            [['address_city'], 'string'],
            [['address_province'], 'string'],
            [['description'], 'string'],
        ];
    }

    /**
     * @inheritdoc
     */
    public function scenarios(): array
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search(array $params): ActiveDataProvider
    {
        $query = ApplicantFamily::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['defaultPageSize' => 20, 'pageSizeLimit' => [1, 100]],
            'sort' => [
                'attributes' => array (
  0 => 'id',
  1 => 'office_id',
  2 => 'applicant_id',
  3 => 'event_id',
  4 => 'family_type',
  5 => 'title',
  6 => 'identity_number',
  7 => 'birth_place',
  8 => 'date_birth',
  9 => 'religion_id',
  10 => 'educational_stage_id',
  11 => 'occupation_id',
  12 => 'income_id',
  13 => 'phone_number',
  14 => 'citizenship_status',
  15 => 'address_street',
  16 => 'address_village',
  17 => 'address_sub_district',
  18 => 'address_city',
  19 => 'address_province',
  20 => 'description',
),
                'defaultOrder' => ['title' => SORT_ASC, 'id' => SORT_ASC],
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            $query->andWhere('0=1');
            return $dataProvider;
        }

        $query->andFilterWhere(['office_id' => $this->office_id]);
        $query->andFilterWhere(['applicant_id' => $this->applicant_id]);
        $query->andFilterWhere(['event_id' => $this->event_id]);
        $query->andFilterWhere(['family_type' => $this->family_type]);
        $query->andFilterWhere(['like', 'title', $this->title]);
        $query->andFilterWhere(['like', 'identity_number', $this->identity_number]);
        $query->andFilterWhere(['like', 'birth_place', $this->birth_place]);
        DateRange::apply($query, 'date_birth', $this->date_birth_from, $this->date_birth_to, true);
        $query->andFilterWhere(['religion_id' => $this->religion_id]);
        $query->andFilterWhere(['educational_stage_id' => $this->educational_stage_id]);
        $query->andFilterWhere(['occupation_id' => $this->occupation_id]);
        $query->andFilterWhere(['income_id' => $this->income_id]);
        $query->andFilterWhere(['like', 'phone_number', $this->phone_number]);
        $query->andFilterWhere(['citizenship_status' => $this->citizenship_status]);
        $query->andFilterWhere(['like', 'address_street', $this->address_street]);
        $query->andFilterWhere(['like', 'address_village', $this->address_village]);
        $query->andFilterWhere(['like', 'address_sub_district', $this->address_sub_district]);
        $query->andFilterWhere(['like', 'address_city', $this->address_city]);
        $query->andFilterWhere(['like', 'address_province', $this->address_province]);
        $query->andFilterWhere(['like', 'description', $this->description]);
        return $dataProvider;
    }
}
