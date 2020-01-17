<?php

namespace backend\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\PricingDetail;

/**
 * PricingDetailSearch represents the model behind the search form about `backend\models\PricingDetail`.
 */
class PricingDetailSearch extends PricingDetail
{
    public function rules()
    {
        return [
            [['id', 'pricing_id', 'feature_id', 'sequence', 'available_status', 'create_time', 'update_time', 'create_by', 'update_by', 'verlock'], 'integer'],
            [['title', 'description'], 'safe'],
        ];
    }

    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = PricingDetail::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'pricing_id' => $this->pricing_id,
            'feature_id' => $this->feature_id,
            'sequence' => $this->sequence,
            'available_status' => $this->available_status,
            'create_time' => $this->create_time,
            'update_time' => $this->update_time,
            'create_by' => $this->create_by,
            'update_by' => $this->update_by,
            'verlock' => $this->verlock,
        ]);

        $query->andFilterWhere(['like', 'title', $this->title])
            ->andFilterWhere(['like', 'description', $this->description]);

        return $dataProvider;
    }
}
