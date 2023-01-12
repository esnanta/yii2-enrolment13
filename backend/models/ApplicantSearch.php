<?php

namespace backend\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\Applicant;

/**
 * ApplicantSearch represents the model behind the search form about `backend\models\Applicant`.
 */
class ApplicantSearch extends Applicant
{
    
    public $user_email;
    
    public function rules()
    {
        return [
            
            //TAMBAHAN
            [['user_email'], 'safe'],    
            
            [['event_id','user_id', 'gender_status', 'date_birth', 'religion_id', 'citizenship_status', 'blood_type', 'height', 'weight', 'child_status', 'final_status', 'date_final', 'approval_status', 'date_approval', 'approved_by', 'created_at', 'updated_at', 'created_by', 'updated_by', 'verlock'], 'integer'],
            [['record_number', 'identity_number', 'birth_certificate_number', 'title','nick_name', 'birth_place', 'address_street', 'address_village', 'address_sub_district', 'address_city', 'address_province', 'phone_number', 'email', 'hobby', 'number_of_sibling', 'number_of_dependent', 'number_of_step_sibling', 'birth_order', 'native_language', 'illness', 'disability', 'file_name', 'description'], 'safe'],
        ];
    }

    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = Applicant::find()->orderBy(['created_at'=>SORT_DESC]);
        $query->joinWith(['user','event']);
        
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        if (!($this->load($params) && $this->validate())) {
            return $dataProvider;
        }

        $query->andFilterWhere([
            'tx_applicant.id' => $this->id,
            'tx_applicant.user_id' => $this->user_id,
            'tx_applicant.event_id' => $this->event_id,
            'tx_applicant.gender_status' => $this->gender_status,
            'tx_applicant.date_birth' => $this->date_birth,
            'tx_applicant.religion_id' => $this->religion_id,
            'tx_applicant.citizenship_status' => $this->citizenship_status,
            'tx_applicant.height' => $this->height,
            'tx_applicant.weight' => $this->weight,
            'tx_applicant.child_status' => $this->child_status,
            'tx_applicant.final_status' => $this->final_status,
            'tx_applicant.date_final' => $this->date_final,
            'tx_applicant.approval_status' => $this->approval_status,
            'tx_applicant.date_approval' => $this->date_approval,
            'tx_applicant.approved_by' => $this->approved_by,
            'tx_applicant.created_at' => $this->created_at,
            'tx_applicant.updated_at' => $this->updated_at,
            'tx_applicant.created_by' => $this->created_by,
            'tx_applicant.updated_by' => $this->updated_by,
            'tx_applicant.verlock' => $this->verlock,
        ]);                
        
        $query->andFilterWhere(['like', 'tx_applicant.record_number', $this->record_number])
            ->andFilterWhere(['like', 'tx_applicant.identity_number', $this->identity_number])
            ->andFilterWhere(['like', 'tx_applicant.birth_certificate_number', $this->birth_certificate_number])
            ->andFilterWhere(['like', 'tx_applicant.title', $this->title])
            ->andFilterWhere(['like', 'tx_applicant.nick_name', $this->nick_name])
            ->andFilterWhere(['like', 'tx_applicant.email', $this->email])
            ->andFilterWhere(['like', 'tx_applicant.birth_place', $this->birth_place])
            ->andFilterWhere(['like', 'tx_applicant.address_street', $this->address_street])
            ->andFilterWhere(['like', 'tx_applicant.address_village', $this->address_village])
            ->andFilterWhere(['like', 'tx_applicant.address_sub_district', $this->address_sub_district])
            ->andFilterWhere(['like', 'tx_applicant.address_city', $this->address_city])
            ->andFilterWhere(['like', 'tx_applicant.address_province', $this->address_province])
            ->andFilterWhere(['like', 'tx_applicant.phone_number', $this->phone_number])
            ->andFilterWhere(['like', 'tx_applicant.hobby', $this->hobby])
            ->andFilterWhere(['like', 'tx_applicant.blood_type', $this->blood_type])
            ->andFilterWhere(['like', 'tx_applicant.number_of_sibling', $this->number_of_sibling])
            ->andFilterWhere(['like', 'tx_applicant.number_of_dependent', $this->number_of_dependent])
            ->andFilterWhere(['like', 'tx_applicant.number_of_step_sibling', $this->number_of_step_sibling])
            ->andFilterWhere(['like', 'tx_applicant.birth_order', $this->birth_order])
            ->andFilterWhere(['like', 'tx_applicant.native_language', $this->native_language])                
            ->andFilterWhere(['like', 'tx_applicant.illness', $this->illness])
            ->andFilterWhere(['like', 'tx_applicant.disability', $this->disability])
            ->andFilterWhere(['like', 'tx_applicant.description', $this->description]);

        $query->andFilterWhere(['like', 'tx_user.email', $this->user_email]);           
        
        return $dataProvider;
    }
}
