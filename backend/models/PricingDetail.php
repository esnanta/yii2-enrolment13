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
            [['pricing_id', 'feature_id', 'sequence', 'available_status', 'created_at', 'updated_at', 'created_by', 'updated_by', 'verlock'], 'integer'],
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
            'created_at'       => Yii::$app->params['Attribute_CreatedAt'],
            'updated_at'       => Yii::$app->params['Attribute_UpdatedAt'],
            'created_by'         => Yii::$app->params['Attribute_CreatedBy'],
            'updated_by'         => Yii::$app->params['Attribute_UpdatedBy'],
            'verlock'           => 'Verlock',
        ];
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
