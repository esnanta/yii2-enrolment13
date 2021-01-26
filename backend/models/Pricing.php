<?php

namespace backend\models;

use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

use \backend\models\base\Pricing as BasePricing;
use common\helper\Helper as Helper;

/**
 * This is the model class for table "tx_product_pricing".
 */
class Pricing extends BasePricing
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            //TAMBAHAN
            [['quantity','total','price','sequence'], 'safe'],                
            [['product_id', 'measure_id', 'created_at', 'updated_at', 'created_by', 'updated_by', 'verlock'], 'integer'],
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
        
        $this->sequence     = Helper::removeNumberSeparator($this->sequence);
        $this->quantity     = Helper::removeNumberSeparator($this->quantity);
        $this->price        = Helper::removeNumberSeparator($this->price);
        $this->total        = $this->quantity*$this->price;

        return true;
    }      
    
    /**
     *
     */
    public function getUrl()
    {
        return Yii::$app->getUrlManager()->createUrl(['product-detail/view', 'id' => $this->id, 'title' => $this->title]);
    }    
    
    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id'                => 'ID',
            'product_id'        => Yii::$app->params['Attribute_Product'],
            'title'             => Yii::$app->params['Attribute_Title'],
            'quantity'          => Yii::$app->params['Attribute_Quantity'],
            'measure_id'        => Yii::$app->params['Attribute_Measure'],
            'total'             => Yii::$app->params['Attribute_Sequence'],
            'total'             => Yii::$app->params['Attribute_Total'],
            'price'             => Yii::$app->params['Attribute_Price'],            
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
