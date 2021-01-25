<?php

namespace backend\models\base;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\behaviors\BlameableBehavior;

/**
 * This is the base model class for table "tx_pricing_detail".
 *
 * @property integer $id
 * @property integer $pricing_id
 * @property integer $feature_id
 * @property string $title
 * @property integer $sequence
 * @property integer $available_status
 * @property string $description
 * @property integer $created_at
 * @property integer $updated_at
 * @property integer $created_by
 * @property integer $updated_by
 * @property string $verlock
 *
 * @property \backend\models\Feature $feature
 * @property \backend\models\Lookup $availableStatus
 * @property \backend\models\Pricing $pricing
 */
class PricingDetail extends \yii\db\ActiveRecord
{
    use \mootensai\relation\RelationTrait;


    /**
    * This function helps \mootensai\relation\RelationTrait runs faster
    * @return array relation names of this model
    */
    public function relationNames()
    {
        return [
            'feature',
            'availableStatus',
            'pricing'
        ];
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['pricing_id', 'feature_id', 'sequence', 'available_status', 'created_at', 'updated_at', 'created_by', 'updated_by', 'verlock'], 'integer'],
            [['description'], 'string'],
            [['title'], 'string', 'max' => 100],
            [['verlock'], 'default', 'value' => '0'],
            [['verlock'], 'mootensai\components\OptimisticLockValidator']
        ];
    }

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'tx_pricing_detail';
    }

    /**
     *
     * @return string
     * overwrite function optimisticLock
     * return string name of field are used to stored optimistic lock
     *
     */
    public function optimisticLock() {
        return 'verlock';
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'pricing_id' => 'Pricing ID',
            'feature_id' => 'Feature ID',
            'title' => 'Title',
            'sequence' => 'Sequence',
            'available_status' => 'Available Status',
            'description' => 'Description',
            'created_at' => 'Create Time',
            'updated_at' => 'Update Time',
            'created_by' => 'Create By',
            'updated_by' => 'Update By',
            'verlock' => 'Verlock',
        ];
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFeature()
    {
        return $this->hasOne(\backend\models\Feature::className(), ['id' => 'feature_id']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAvailableStatus()
    {
        return $this->hasOne(\backend\models\Lookup::className(), ['id' => 'available_status']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPricing()
    {
        return $this->hasOne(\backend\models\Pricing::className(), ['id' => 'pricing_id']);
    }
    
    /**
     * @inheritdoc
     * @return array mixed
     */
    public function behaviors()
    {
        return [
            'timestamp' => [
                'class' => TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
            ],
            'blameable' => [
                'class' => BlameableBehavior::className(),
                'createdByAttribute' => 'created_by',
                'updatedByAttribute' => 'updated_by',
            ],
        ];
    }
}
