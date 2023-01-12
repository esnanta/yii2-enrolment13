<?php

namespace backend\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\ApplicantFamily;

/**
 * ApplicantFamilySearch represents the model behind the search form about `backend\models\ApplicantFamily`.
 */
class ApplicantFamilySearch extends ApplicantFamily
{
    
    public $applicant_record_number;
    public $applicant_title;
    
    public function rules()
    {
        return [
            
            //TAMBAHAN
            [['applicant_record_number', 'applicant_title'], 'safe'],            
                        
            [['id', 'applicant_id', 'event_id', 'family_type', 'date_birth', 'religion_id', 'educational_stage_id', 'occupation_id', 'income_id', 'citizenship_status', 'created_at', 'updated_at', 'created_by', 'updated_by', 'verlock'], 'integer'],
            [['title', 'identity_number', 'birth_place', 'phone_number', 'address_street', 'address_village', 'address_sub_district', 'address_city', 'address_province', 'description'], 'safe'],
        ];
    }

    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = ApplicantFamily::find()->orderBy(['created_at'=>SORT_DESC]);
        $query->joinWith(['event']);
        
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
            'tx_applicant_family.id' => $this->id,
            'tx_applicant_family.event_id' => $this->event_id,
            'tx_applicant_family.applicant_id' => $this->applicant_id,
            'tx_applicant_family.family_type' => $this->family_type,
            'tx_applicant_family.date_birth' => $this->date_birth,
            'tx_applicant_family.religion_id' => $this->religion_id,
            'tx_applicant_family.educational_stage_id' => $this->educational_stage_id,
            'tx_applicant_family.occupation_id' => $this->occupation_id,
            'tx_applicant_family.income_id' => $this->income_id,
            'tx_applicant_family.citizenship_status' => $this->citizenship_status,
            'tx_applicant_family.created_at' => $this->created_at,
            'tx_applicant_family.updated_at' => $this->updated_at,
            'tx_applicant_family.created_by' => $this->created_by,
            'tx_applicant_family.updated_by' => $this->updated_by,
            'tx_applicant_family.verlock' => $this->verlock,
        ]);

        $query->andFilterWhere(['like', 'tx_applicant_family.title', $this->title])
            ->andFilterWhere(['like', 'tx_applicant_family.identity_number', $this->identity_number])
            ->andFilterWhere(['like', 'tx_applicant_family.birth_place', $this->birth_place])
            ->andFilterWhere(['like', 'tx_applicant_family.phone_number', $this->phone_number])
            ->andFilterWhere(['like', 'tx_applicant_family.address_street', $this->address_street])
            ->andFilterWhere(['like', 'tx_applicant_family.address_village', $this->address_village])
            ->andFilterWhere(['like', 'tx_applicant_family.address_sub_district', $this->address_sub_district])
            ->andFilterWhere(['like', 'tx_applicant_family.address_city', $this->address_city])
            ->andFilterWhere(['like', 'tx_applicant_family.address_province', $this->address_province])
            ->andFilterWhere(['like', 'tx_applicant_family.description', $this->description]);

        $query->andFilterWhere(['like', 'tx_applicant.record_number', $this->applicant_record_number])
            ->andFilterWhere(['like', 'tx_applicant.title', $this->applicant_title]);        
        
        return $dataProvider;
    }
}
