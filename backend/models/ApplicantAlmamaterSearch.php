<?php

namespace backend\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\ApplicantAlmamater;

/**
 * ApplicantAlmamaterSearch represents the model behind the search form about `backend\models\ApplicantAlmamater`.
 */
class ApplicantAlmamaterSearch extends ApplicantAlmamater
{
    
    public $applicant_record_number;
    public $applicant_title;
        
    public function rules()
    {
        return [
            
            //TAMBAHAN
            [['applicant_record_number', 'applicant_title'], 'safe'],            
                        
	    [['id', 'event_id', 'applicant_id', 'educational_stage_id', 'school_status', 'date_graduation', 'study_time_length', 'tuition_payer', 'residence_id', 'distance', 'transportation_id', 'created_at', 'updated_at', 'created_by', 'updated_by', 'verlock'], 'integer'],
            [['title', 'national_school_principal_number', 'national_registration_number', 'school_registration_number', 'phone_number', 'certificate_serial_number', 'examination_serial_number', 'examination_card_number', 'address_street', 'address_village', 'address_sub_district', 'address_city', 'address_province', 'description'], 'safe'],
        ];
    }

    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = ApplicantAlmamater::find()->orderBy(['created_at'=>SORT_DESC]);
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
           'tx_applicant_almamater.id' => $this->id,
           'tx_applicant_almamater.event_id' => $this->event_id,
           'tx_applicant_almamater.applicant_id' => $this->applicant_id,
           'tx_applicant_almamater.educational_stage_id' => $this->educational_stage_id,
           'tx_applicant_almamater.school_status' => $this->school_status,
           'tx_applicant_almamater.date_graduation' => $this->date_graduation,
           'tx_applicant_almamater.study_time_length' => $this->study_time_length,
           'tx_applicant_almamater.tuition_payer' => $this->tuition_payer,
           'tx_applicant_almamater.residence_id' => $this->residence_id,
           'tx_applicant_almamater.distance' => $this->distance,
           'tx_applicant_almamater.transportation_id' => $this->transportation_id,
           'tx_applicant_almamater.created_at' => $this->created_at,
           'tx_applicant_almamater.updated_at' => $this->updated_at,
           'tx_applicant_almamater.created_by' => $this->created_by,
           'tx_applicant_almamater.updated_by' => $this->updated_by,
           'tx_applicant_almamater.verlock' => $this->verlock,  
        ]);

        $query->andFilterWhere(['like', 'tx_applicant_almamater.title', $this->title])
            ->andFilterWhere(['like', 'tx_applicant_almamater.phone_number', $this->phone_number])                
            ->andFilterWhere(['like', 'tx_applicant_almamater.national_school_principal_number', $this->national_school_principal_number])
            ->andFilterWhere(['like', 'tx_applicant_almamater.national_registration_number', $this->national_registration_number])
            ->andFilterWhere(['like', 'tx_applicant_almamater.school_registration_number', $this->school_registration_number])
            ->andFilterWhere(['like', 'tx_applicant_almamater.study_time_length', $this->study_time_length])
            ->andFilterWhere(['like', 'tx_applicant_almamater.certificate_serial_number', $this->certificate_serial_number])
            ->andFilterWhere(['like', 'tx_applicant_almamater.examination_serial_number', $this->examination_serial_number])
            ->andFilterWhere(['like', 'tx_applicant_almamater.examination_card_number', $this->examination_card_number])
            ->andFilterWhere(['like', 'tx_applicant_academic.address_street', $this->address_street])
            ->andFilterWhere(['like', 'tx_applicant_academic.address_village', $this->address_village])
            ->andFilterWhere(['like', 'tx_applicant_academic.address_sub_district', $this->address_sub_district])
            ->andFilterWhere(['like', 'tx_applicant_academic.address_city', $this->address_city])
            ->andFilterWhere(['like', 'tx_applicant_academic.address_province', $this->address_province])                
            ->andFilterWhere(['like', 'tx_applicant_almamater.description', $this->description]);

        $query->andFilterWhere(['like', 'tx_applicant.record_number', $this->applicant_record_number])
            ->andFilterWhere(['like', 'tx_applicant.title', $this->applicant_title]);   
        
        return $dataProvider;
    }
}
