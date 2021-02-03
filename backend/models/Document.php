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
    
    const APPROVAL_STATUS_UNCONFIRM     = 1;
    const APPROVAL_STATUS_APPROVE       = 2;
    const APPROVAL_STATUS_REJECT        = 3;    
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

    public static function getArrayApprovalStatus()
    {
        return [
            //MASTER
            self::APPROVAL_STATUS_UNCONFIRM     => 'Antrian',
            self::APPROVAL_STATUS_REJECT        => 'Ditolak',
            self::APPROVAL_STATUS_APPROVE       => 'Disetujui',
        ];
    }

    public static function getOneApprovalStatus($_module = null)
    {
        if($_module)
        {
            $arrayModule = self::getArrayApprovalStatus();
            $returnValue = 'NULL';

            switch ($_module) {
                case ($_module == self::APPROVAL_STATUS_UNCONFIRM):
                    $returnValue = '<span class="label label-warning">'.$arrayModule[$_module].'</span>';
                    break;
                case ($_module == self::APPROVAL_STATUS_REJECT):
                    $returnValue = '<span class="label label-danger">'.$arrayModule[$_module].'</span>';
                    break;
                case ($_module == self::APPROVAL_STATUS_APPROVE):
                    $returnValue = '<span class="label label-success">'.$arrayModule[$_module].'</span>';
                    break;
                default:
                    $returnValue = '<span class="label label-default">'.$arrayModule[$_module].'</span>';
            }

            return $returnValue;
        }
        else
            return;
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
