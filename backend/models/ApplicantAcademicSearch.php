<?php

namespace backend\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\ApplicantAcademic;

/**
 * ApplicantAcademicSearch represents the model behind the search form about `backend\models\ApplicantAcademic`.
 */
class ApplicantAcademicSearch extends ApplicantAcademic
{
    
    public $applicant_record_number;
    public $applicant_title;
    
    public function rules()
    {
        return [
            
            //TAMBAHAN
            [['applicant_record_number', 'applicant_title'], 'safe'],                        
            
            [['id', 'applicant_id', 'academic_year_id', 'residence_id', 'transportation_id', 'tuition_payer_status', 'create_time', 'update_time', 'create_by', 'update_by', 'verlock'], 'integer'],
            [['title', 'national_registration_number', 'school_registration_number', 'address_street', 'address_village', 'address_sub_district', 'address_city', 'address_province', 'distance', 'description'], 'safe'],
        ];
    }

    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = ApplicantAcademic::find()->orderBy(['create_time'=>SORT_DESC]);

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
            'tx_applicant_academic.id' => $this->id,
            'tx_applicant_academic.applicant_id' => $this->applicant_id,
            'tx_applicant_academic.academic_year_id' => $this->academic_year_id,
            'tx_applicant_academic.residence_id' => $this->residence_id,
            'tx_applicant_academic.transportation_id' => $this->transportation_id,
            'tx_applicant_academic.tuition_payer_status' => $this->tuition_payer_status,
            'tx_applicant_academic.create_time' => $this->create_time,
            'tx_applicant_academic.update_time' => $this->update_time,
            'tx_applicant_academic.create_by' => $this->create_by,
            'tx_applicant_academic.update_by' => $this->update_by,
            'tx_applicant_academic.verlock' => $this->verlock,
        ]);

        $query->andFilterWhere(['like', 'tx_applicant_academic.title', $this->title])
            ->andFilterWhere(['like', 'tx_applicant_academic.national_registration_number', $this->national_registration_number])
            ->andFilterWhere(['like', 'tx_applicant_academic.school_registration_number', $this->school_registration_number])
            ->andFilterWhere(['like', 'tx_applicant_academic.address_street', $this->address_street])
            ->andFilterWhere(['like', 'tx_applicant_academic.address_village', $this->address_village])
            ->andFilterWhere(['like', 'tx_applicant_academic.address_sub_district', $this->address_sub_district])
            ->andFilterWhere(['like', 'tx_applicant_academic.address_city', $this->address_city])
            ->andFilterWhere(['like', 'tx_applicant_academic.address_province', $this->address_province])
            ->andFilterWhere(['like', 'tx_applicant_academic.distance', $this->distance])
            ->andFilterWhere(['like', 'tx_applicant_academic.description', $this->description]);

        $query->andFilterWhere(['like', 'tx_applicant.record_number', $this->applicant_record_number])
            ->andFilterWhere(['like', 'tx_applicant.title', $this->applicant_title]);  
        
        return $dataProvider;
    }
}
