<?php

namespace backend\models\search;

use common\models\Document;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class DocumentSearch extends Document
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
            ['quantity', 'integer'],
            ['sequence', 'integer'],
            ['description', 'string'],
        ];
    }

    public function search(array $params): ActiveDataProvider
    {
        $query = Document::find();
        $provider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'attributes' => ['id', 'title', 'quantity', 'sequence', 'description'],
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
        $query->andFilterWhere(['quantity' => $this->quantity]);
        $query->andFilterWhere(['sequence' => $this->sequence]);
        $query->andFilterWhere(['like', 'title', $this->title]);
        $query->andFilterWhere(['like', 'description', $this->description]);
        return $provider;
    }
}
