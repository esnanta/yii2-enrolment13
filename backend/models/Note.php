<?php

namespace backend\models;

use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

use \backend\models\base\Note as BaseNote;
use common\helper\Helper as Helper;

/**
 * This is the model class for table "tx_note".
 */
class Note extends BaseNote
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return array_replace_recursive(parent::rules(),
	    [
            [['note_type_id', 'staff_id', 'date_issued', 'date_due', 'create_time', 'update_time', 'create_by', 'update_by', 'verlock'], 'integer'],
            [['description'], 'string'],
            [['title'], 'string', 'max' => 100],
            [['verlock'], 'default', 'value' => '0'],
            [['verlock'], 'mootensai\components\OptimisticLockValidator']
        ]);
    }
    
    public function beforeSave($insert) {
        if (!parent::beforeSave($insert)) {
            return false;
        }

        $this->date_issued  = Helper::setDateToNoon($this->date_issued);
        $this->date_due     = Helper::setDateToNoon($this->date_due);
        
        return true;
    }          
    
    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id'                => 'ID',
            'staff_id'          => Yii::$app->params['Attribute_Staff'],
            'note_type_id'      => Yii::$app->params['Attribute_Type'],
            'title'             => Yii::$app->params['Attribute_Title'],
            'description'       => Yii::$app->params['Attribute_Description'],
            'date_issued'       => Yii::$app->params['Attribute_DateIssued'],
            'date_due'          => Yii::$app->params['Attribute_DateDue'],
            'create_time'       => Yii::$app->params['Attribute_CreateTime'],
            'update_time'       => Yii::$app->params['Attribute_UpdateTime'],
            'create_by'         => Yii::$app->params['Attribute_CreateBy'],
            'update_by'         => Yii::$app->params['Attribute_UpdateBy'],
            'verlock'           => 'Verlock',
        ];
    }    
	          
    public function getUrl()
    {
        return Yii::$app->getUrlManager()->createUrl(['note/view', 'id' => $this->id, 'title' => $this->title]);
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
