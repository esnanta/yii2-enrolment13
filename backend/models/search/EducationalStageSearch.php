<?php

namespace backend\models\search;

use common\models\EducationalStage;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class EducationalStageSearch extends EducationalStage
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
            ['sequence', 'integer'],
            ['description', 'string'],
        ];
    }

    public function search(array $params): ActiveDataProvider
    {
        $query = EducationalStage::find();
        $provider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'attributes' => ['id', 'title', 'sequence', 'description'],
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
        $query->andFilterWhere(['sequence' => $this->sequence]);
        $query->andFilterWhere(['like', 'title', $this->title]);
        $query->andFilterWhere(['like', 'description', $this->description]);
        return $provider;
    }
}
