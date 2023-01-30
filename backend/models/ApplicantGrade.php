<?php

namespace backend\models;

use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

use \backend\models\base\ApplicantGrade as BaseApplicantGrade;

/**
 * This is the model class for table "tx_applicant_grade".
 */
class ApplicantGrade extends BaseApplicantGrade
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            //[['applicant_id'], 'required'],                    

            [['applicant_id', 'event_id', 'course_id', 'semester_id', 'created_at', 'updated_at', 'created_by', 'updated_by', 'verlock'], 'integer'],
            [['grade'], 'number'],
            [['description'], 'string'],
            [['title'], 'string', 'max' => 100],
            [['verlock'], 'default', 'value' => '0'],
            [['verlock'], 'mootensai\components\OptimisticLockValidator']
        ];          
    }
	   
    public function beforeSave($insert) {

        if(empty($this->event_id)){
            $this->event_id                 = $this->applicant->event_id;
        }
        
        return parent::beforeSave($insert);
    }  
    
    
    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id'                => 'ID',
            'applicant_id'      => Yii::$app->params['Attribute_Applicant'],
            'event_id'          => Yii::$app->params['Attribute_Event'],
            'course_id'         => Yii::$app->params['Attribute_Course'],
            'title'             => Yii::$app->params['Attribute_Title'],
            'semester_id'       => Yii::$app->params['Attribute_Semester'],
            'grade'             => Yii::$app->params['Attribute_Grade'],
            'description'       => Yii::$app->params['Attribute_Description'],
            'created_at'        => Yii::$app->params['Attribute_CreatedAt'],
            'updated_at'        => Yii::$app->params['Attribute_UpdatedAt'],
            'created_by'        => Yii::$app->params['Attribute_CreatedBy'],
            'updated_by'        => Yii::$app->params['Attribute_UpdatedBy'],
            'verlock'           => 'Verlock',
        ];
    }    
    
    /**
     *
     */
    public function getUrl()
    {
        return Yii::$app->getUrlManager()->createUrl(['applicant-grade/view', 'id' => $this->id, 'title' => $this->title]);
    }     

    public function behaviors() {
        return [
            [
                'class' => BlameableBehavior::className(),
                'createdByAttribute' => 'created_by',
                'updatedByAttribute' => 'updated_by',
            ],
            'timestamp' => [
                'class' => TimestampBehavior::className(),
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_INSERT => ['created_at', 'updated_at'],
                    ActiveRecord::EVENT_BEFORE_UPDATE => ['updated_at'],
                ],
            ],
        ];
    }       
}    
