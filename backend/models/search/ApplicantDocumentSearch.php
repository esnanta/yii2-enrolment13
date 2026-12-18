<?php

namespace backend\models\search;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use common\models\ApplicantDocument;

/**
 * ApplicantDocumentSearch represents the model behind the search form about `common\models\ApplicantDocument`.
 */
class ApplicantDocumentSearch extends ApplicantDocument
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
            [['document_id'], 'integer'],
            [['title'], 'string'],
            [['quantity'], 'integer'],
            [['file_name'], 'string'],
            [['document_status'], 'integer'],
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
        $query = ApplicantDocument::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['defaultPageSize' => 20, 'pageSizeLimit' => [1, 100]],
            'sort' => [
                'attributes' => array (
  0 => 'id',
  1 => 'office_id',
  2 => 'applicant_id',
  3 => 'event_id',
  4 => 'document_id',
  5 => 'title',
  6 => 'quantity',
  7 => 'file_name',
  8 => 'document_status',
  9 => 'description',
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
        $query->andFilterWhere(['document_id' => $this->document_id]);
        $query->andFilterWhere(['like', 'title', $this->title]);
        $query->andFilterWhere(['quantity' => $this->quantity]);
        $query->andFilterWhere(['like', 'file_name', $this->file_name]);
        $query->andFilterWhere(['document_status' => $this->document_status]);
        $query->andFilterWhere(['like', 'description', $this->description]);
        return $dataProvider;
    }
}
