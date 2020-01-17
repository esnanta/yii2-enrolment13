<?php

namespace backend\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\Quote;

/**
 * QuoteSearch represents the model behind the search form about `backend\models\Quote`.
 */
class QuoteSearch extends Quote
{
    public function rules()
    {
        return [
            [['id', 'create_time', 'update_time', 'create_by', 'update_by', 'verlock'], 'integer'],
            [['title', 'content', 'source'], 'safe'],
        ];
    }

    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = Quote::find()->orderBy(['create_time'=>SORT_DESC]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'create_time' => $this->create_time,
            'update_time' => $this->update_time,
            'create_by' => $this->create_by,
            'update_by' => $this->update_by,
            'verlock' => $this->verlock,
        ]);

        $query->andFilterWhere(['like', 'title', $this->title])
            ->andFilterWhere(['like', 'content', $this->content])
            ->andFilterWhere(['like', 'source', $this->source]);

        return $dataProvider;
    }
}
