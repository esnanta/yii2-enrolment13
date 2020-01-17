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
            [['product_id', 'measure_id', 'create_time', 'update_time', 'create_by', 'update_by', 'verlock'], 'integer'],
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
