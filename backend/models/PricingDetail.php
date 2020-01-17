<?php

namespace backend\models;

use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

use \backend\models\base\PricingDetail as BasePricingDetail;

/**
 * This is the model class for table "tx_pricing_detail".
 */
class PricingDetail extends BasePricingDetail
{
    public $dummy_feature_id;
    public $dummy_sequence;
    public $dummy_description;
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['dummy_feature_id','dummy_sequence','dummy_description'], 'safe'],
            [['pricing_id', 'feature_id', 'sequence', 'available_status', 'create_time', 'update_time', 'create_by', 'update_by', 'verlock'], 'integer'],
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
        
        $this->title     = $this->feature->title;

        return true;
    }       
	
    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            
            'dummy_feature_id'  => Yii::$app->params['Attribute_Feature'],
            'dummy_sequence'    => Yii::$app->params['Attribute_Sequence'],
            'dummy_description' => Yii::$app->params['Attribute_Description'],            
            
            'id'                => 'ID',
            'pricing_id'        => Yii::$app->params['Attribute_Product'],
            'feature_id'        => Yii::$app->params['Attribute_Feature'],
            'title'             => Yii::$app->params['Attribute_Title'],
            'sequence'          => Yii::$app->params['Attribute_Sequence'],
            'available_status'  => Yii::$app->params['Attribute_Status'],
            'description'       => Yii::$app->params['Attribute_Description'],
            'create_time'       => Yii::$app->params['Attribute_CreateTime'],
            'update_time'       => Yii::$app->params['Attribute_UpdateTime'],
            'create_by'         => Yii::$app->params['Attribute_CreateBy'],
            'update_by'         => Yii::$app->params['Attribute_UpdateBy'],
            'verlock'           => 'Verlock',
        ];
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
