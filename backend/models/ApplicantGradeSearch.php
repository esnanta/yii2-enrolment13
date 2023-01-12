<?php

namespace backend\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\models\ApplicantGrade;

/**
 * ApplicantGradeSearch represents the model behind the search form about `backend\models\ApplicantGrade`.
 */
class ApplicantGradeSearch extends ApplicantGrade
{
    
    public $applicant_record_number;
    public $applicant_title;
        
    public function rules()
    {
        return [
            
            //TAMBAHAN
            [['applicant_record_number', 'applicant_title'], 'safe'],            
                        
            [['id', 'applicant_id', 'event_id', 'course_id', 'semester_id', 'created_at', 'updated_at', 'created_by', 'updated_by', 'verlock'], 'integer'],
            [['title', 'description'], 'safe'],
            [['grade'], 'number'],
        ];
    }

    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    public function search($params)
    {
        $query = ApplicantGrade::find()->orderBy(['created_at'=>SORT_DESC]);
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
            'tx_applicant_grade.id' => $this->id,
            'tx_applicant_grade.applicant_id' => $this->applicant_id,
            'tx_applicant_grade.event_id' => $this->event_id,
            'tx_applicant_grade.course_id' => $this->course_id,
            'tx_applicant_grade.semester_id' => $this->semester_id,
            'tx_applicant_grade.grade' => $this->grade,
            'tx_applicant_grade.created_at' => $this->created_at,
            'tx_applicant_grade.updated_at' => $this->updated_at,
            'tx_applicant_grade.created_by' => $this->created_by,
            'tx_applicant_grade.updated_by' => $this->updated_by,
            'tx_applicant_grade.verlock' => $this->verlock,
        ]);

        $query->andFilterWhere(['like', 'tx_applicant_grade.title', $this->title])
            ->andFilterWhere(['like', 'tx_applicant_grade.description', $this->description]);
        
        $query->andFilterWhere(['like', 'tx_applicant.record_number', $this->applicant_record_number])
            ->andFilterWhere(['like', 'tx_applicant.title', $this->applicant_title]);        
        
        return $dataProvider;
    }
}
