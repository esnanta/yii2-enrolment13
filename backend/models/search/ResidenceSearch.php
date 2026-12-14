<?php

namespace backend\models\search;

use common\models\Residence;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class ResidenceSearch extends Residence
{
    public function scenarios(): array
    {
        return Model::scenarios();
    }

    public function rules(): array
    {
        return [
            ['id', 'integer'],
            ['title', 'string'],
            ['description', 'string'],
        ];
    }

    public function search(array $params): ActiveDataProvider
    {
        $query = Residence::find();
        $provider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'attributes' => ['id', 'title', 'description'],
                'defaultOrder' => ['id' => SORT_ASC],
            ],
        ]);
        if (!$this->load($params)) {
            return $provider;
        }
        if (!$this->validate()) {
            $query->andWhere('0=1');
            return $provider;
        }

        $query->andFilterWhere(['id' => $this->id]);
        $query->andFilterWhere(['like', 'title', $this->title]);
        $query->andFilterWhere(['like', 'description', $this->description]);
        return $provider;
    }
}
