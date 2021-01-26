<?php

namespace backend\models;

use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

use \backend\models\base\Product as BaseProduct;

/**
 * This is the model class for table "tx_product".
 */
class Product extends BaseProduct
{
    public static $path='/images';
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return array_replace_recursive(parent::rules(),
	    [
            [['product_type_id', 'created_at', 'updated_at', 'created_by', 'updated_by', 'verlock'], 'integer'],
            [['content', 'description'], 'string'],
            [['title'], 'string', 'max' => 100],
            [['cover'], 'string', 'max' => 300],
            [['verlock'], 'default', 'value' => '0'],
            [['verlock'], 'mootensai\components\OptimisticLockValidator']
        ]);
    }
	
    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id'                => 'ID',
            'title'             => Yii::$app->params['Attribute_Title'],
            'product_type_id'   => Yii::$app->params['Attribute_Type'],
            'content'           => Yii::$app->params['Attribute_Content'],
            'description'       => Yii::$app->params['Attribute_Description'],
            'cover_url'         => Yii::$app->params['Attribute_Cover'],
            'created_at'       => Yii::$app->params['Attribute_CreatedAt'],
            'updated_at'       => Yii::$app->params['Attribute_UpdatedAt'],
            'created_by'         => Yii::$app->params['Attribute_CreatedBy'],
            'updated_by'         => Yii::$app->params['Attribute_UpdatedBy'],
            'verlock'           => 'Verlock',
        ];
    }
    
    /**
     *
     */
    public function getUrl()
    {
        return Yii::$app->getUrlManager()->createUrl(['product/view', 'id' => $this->id, 'title' => $this->title]);
    }    
       
    public function getCoverUrl() 
    {
        // return a default image placeholder if your source avatar is not found
        $file_name = isset($this->cover) ? $this->cover : Yii::$app->urlManager->baseUrl .self::$path.'/'.'default-images.jpg';
        return $file_name;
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
