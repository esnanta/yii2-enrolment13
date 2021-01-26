<?php

namespace backend\models;

use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

use \backend\models\base\Document as BaseDocument;

/**
 * This is the model class for table "tx_document".
 */
class Document extends BaseDocument
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return array_replace_recursive(parent::rules(),
	    [
            [['description'], 'string'],
            [['sequence','quantity', 'created_at', 'updated_at', 'created_by', 'updated_by', 'verlock'], 'integer'],
            [['title'], 'string', 'max' => 100],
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
            'quantity'          => Yii::$app->params['Attribute_Quantity'],
            'sequence'          => Yii::$app->params['Attribute_Sequence'],
            'description'       => Yii::$app->params['Attribute_Description'],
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
        return Yii::$app->getUrlManager()->createUrl(['document/view', 'id' => $this->id, 'title' => $this->title]);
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
