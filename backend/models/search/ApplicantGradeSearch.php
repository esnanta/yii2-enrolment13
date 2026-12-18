<?php

namespace backend\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\ApplicantGrade;

/**
 * ApplicantGradeSearch represents the model behind the search form about `common\models\ApplicantGrade`.
 */
class ApplicantGradeSearch extends ApplicantGrade
{
    /**
     * @inheritdoc
     */
    public function rules(): array
    {
        return [
            [['office_id'], 'integer'],
            [['applicant_id'], 'integer'],
            [['event_id'], 'integer'],
            [['course_id'], 'integer'],
            [['title'], 'string'],
            [['semester_id'], 'integer'],
            [['grade'], 'string'],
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
        $query = ApplicantGrade::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['defaultPageSize' => 20, 'pageSizeLimit' => [1, 100]],
            'sort' => [
                'attributes' => array (
  0 => 'id',
  1 => 'office_id',
  2 => 'applicant_id',
  3 => 'event_id',
  4 => 'course_id',
  5 => 'title',
  6 => 'semester_id',
  7 => 'grade',
  8 => 'description',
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
        $query->andFilterWhere(['course_id' => $this->course_id]);
        $query->andFilterWhere(['like', 'title', $this->title]);
        $query->andFilterWhere(['semester_id' => $this->semester_id]);
        $query->andFilterWhere(['like', 'grade', $this->grade]);
        $query->andFilterWhere(['like', 'description', $this->description]);
        return $dataProvider;
    }
}
