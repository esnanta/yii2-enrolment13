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
            [['applicant_id'], 'required'],                    

            [['applicant_id', 'course_id', 'semester_id', 'create_time', 'update_time', 'create_by', 'update_by', 'verlock'], 'integer'],
            [['grade'], 'number'],
            [['description'], 'string'],
            [['title'], 'string', 'max' => 100],
            [['verlock'], 'default', 'value' => '0'],
            [['verlock'], 'mootensai\components\OptimisticLockValidator']
        ];          
    }
	
    public function beforeSave($insert) {
        if (!parent::beforeSave($insert)) {
            return false;
        }
        
        //ATUR HURUF BESAR DI AWAL KATA-KATA
        $this->title    = ucwords($this->title);        
    }
    
    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id'                => 'ID',
            'applicant_id'      => Yii::$app->params['Attribute_Applicant'],
            'course_id'         => Yii::$app->params['Attribute_Course'],
            'title'             => Yii::$app->params['Attribute_Title'],
            'semester_id'       => Yii::$app->params['Attribute_Semester'],
            'grade'             => Yii::$app->params['Attribute_Grade'],
            'description'       => Yii::$app->params['Attribute_Description'],
            'create_time'       => Yii::$app->params['Attribute_CreateTime'],
            'update_time'       => Yii::$app->params['Attribute_UpdateTime'],
            'create_by'         => Yii::$app->params['Attribute_CreateBy'],
            'update_by'         => Yii::$app->params['Attribute_UpdateBy'],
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
                'createdByAttribute' => 'create_by',
                'updatedByAttribute' => 'update_by',
            ],
            'timestamp' => [
                'class' => TimestampBehavior::className(),
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_INSERT => ['create_time', 'update_time'],
                    ActiveRecord::EVENT_BEFORE_UPDATE => ['update_time'],
                ],
            ],
        ];
    }       
}    
