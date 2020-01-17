<?php

namespace backend\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\ApplicantStanding;

/**
 * ApplicantStandingSearch represents the model behind the search form about `backend\models\ApplicantStanding`.
 */
class ApplicantStandingSearch extends ApplicantStanding
{
    
    public $applicant_record_number;
    public $applicant_title;    
    
    public function rules()
    {
        return [
            
            //TAMBAHAN
            [['applicant_record_number', 'applicant_title'], 'safe'],              
            
            [['id', 'applicant_id', 'final_status', 'date_final', 'approval_status', 'date_approval', 'create_time', 'update_time', 'create_by', 'update_by', 'verlock'], 'integer'],
            [['title'], 'safe'],
        ];
    }

    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = ApplicantStanding::find()->orderBy(['create_time'=>SORT_DESC]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);
        $query->joinWith(['applicant']);
        
        // Important: here is how we set up the sorting
        // The key is the attribute name on our "TourSearch" instance
        $dataProvider->sort->attributes['applicant'] = [
            // The tables are the ones our relation are configured to
            // in my case they are prefixed with "tbl_"
            'asc' => ['tx_applicant.record_number' => SORT_ASC],
            'desc' => ['tx_applicant.record_number' => SORT_DESC],
        ];            
        
        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'tx_applicant_standing.id' => $this->id,
            'tx_applicant_standing.applicant_id' => $this->applicant_id,
            'tx_applicant_standing.final_status' => $this->final_status,
            'tx_applicant_standing.date_final' => $this->date_final,
            'tx_applicant_standing.approval_status' => $this->approval_status,
            'tx_applicant_standing.date_approval' => $this->date_approval,
            'tx_applicant_standing.create_time' => $this->create_time,
            'tx_applicant_standing.update_time' => $this->update_time,
            'tx_applicant_standing.create_by' => $this->create_by,
            'tx_applicant_standing.update_by' => $this->update_by,
            'tx_applicant_standing.verlock' => $this->verlock,
        ]);

        $query->andFilterWhere(['like', 'title', $this->title]);
        
        $query->andFilterWhere(['like', 'tx_applicant.record_number', $this->applicant_record_number])
            ->andFilterWhere(['like', 'tx_applicant.title', $this->applicant_title]);  
        
        return $dataProvider;
    }
}
