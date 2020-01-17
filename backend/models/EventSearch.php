<?php

namespace backend\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\Event;
use kartik\daterange\DateRangeBehavior;

/**
 * EventSearch represents the model behind the search form about `backend\models\Event`.
 */
class EventSearch extends Event
{
    
    public $date_start_range;
    public $date_start_first;
    public $date_start_last;    
    
    public $date_end_range;
    public $date_end_first;
    public $date_end_last;  
    
    public function behaviors()
    {
        return [
            [
                'class' => DateRangeBehavior::className(),
                'attribute' => 'date_start_range',
                'dateStartAttribute' => 'date_start_first',
                'dateEndAttribute' => 'date_start_last',
            ],
            [
                'class' => DateRangeBehavior::className(),
                'attribute' => 'date_end_range',
                'dateStartAttribute' => 'date_end_first',
                'dateEndAttribute' => 'date_end_last',
            ],            
        ];
    }    
    
    public function rules()
    {
        return [
            [['id', 'date_start', 'date_end', 'create_time', 'update_time', 'create_by', 'update_by'], 'integer'],
            [['title', 'location', 'description'], 'safe'],
            [['date_start_range', 'date_end_range'], 'match', 'pattern' => '/^.+\s\-\s.+$/'],
        ];
    }

    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = Event::find()->orderBy(['create_time'=>SORT_DESC]);   
        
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
        ]);

        $query->andFilterWhere(['like', 'title', $this->title])
            ->andFilterWhere(['like', 'location', $this->location])
            ->andFilterWhere(['like', 'description', $this->description]);

        $query->andFilterWhere(['>=', 'date_start', $this->date_start_first])
              ->andFilterWhere(['<', 'date_start', $this->date_start_last]);      
        
        $query->andFilterWhere(['>=', 'date_end', $this->date_end_first])
              ->andFilterWhere(['<', 'date_end', $this->date_end_last]);           
        
        return $dataProvider;
    }
}
