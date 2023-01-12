<?php

namespace backend\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\ApplicantDocument;

/**
 * ApplicantDocumentSearch represents the model behind the search form about `backend\models\ApplicantDocument`.
 */
class ApplicantDocumentSearch extends ApplicantDocument
{
    
    public $applicant_record_number;
    public $applicant_title;
    
    public function rules()
    {
        return [
            
            //TAMBAHAN
            [['applicant_record_number', 'applicant_title'], 'safe'],            
            
            [['id', 'applicant_id', 'event_id', 'quantity', 'document_id', 'document_status', 'created_at', 'updated_at', 'created_by', 'updated_by', 'verlock'], 'integer'],
            [['title', 'file_name', 'description'], 'safe'],
        ];
    }

    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = ApplicantDocument::find()->orderBy(['created_at'=>SORT_DESC]);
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
            'tx_applicant_document.id' => $this->id,
            'tx_applicant_document.event_id' => $this->event_id,
            'tx_applicant_document.applicant_id' => $this->applicant_id,
            'tx_applicant_document.quantity' => $this->quantity,
            'tx_applicant_document.document_id' => $this->document_id,
            'tx_applicant_document.document_status' => $this->document_status,
            'tx_applicant_document.created_at' => $this->created_at,
            'tx_applicant_document.updated_at' => $this->updated_at,
            'tx_applicant_document.created_by' => $this->created_by,
            'tx_applicant_document.updated_by' => $this->updated_by,
            'tx_applicant_document.verlock' => $this->verlock,
        ]);

        $query->andFilterWhere(['like', 'tx_applicant_document.title', $this->title])
            ->andFilterWhere(['like', 'tx_applicant_document.file_name', $this->file_name])
            ->andFilterWhere(['like', 'tx_applicant_document.description', $this->description]);

        $query->andFilterWhere(['like', 'tx_applicant.record_number', $this->applicant_record_number])
            ->andFilterWhere(['like', 'tx_applicant.title', $this->applicant_title]);        
        
        return $dataProvider;
    }
}
