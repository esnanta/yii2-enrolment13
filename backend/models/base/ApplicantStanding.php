<?php

namespace backend\models\base;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\behaviors\BlameableBehavior;

/**
 * This is the base model class for table "tx_applicant_standing".
 *
 * @property integer $id
 * @property integer $applicant_id
 * @property string $title
 * @property integer $final_status
 * @property integer $date_final
 * @property integer $approval_status
 * @property integer $date_approval
 * @property string $description
 * @property integer $created_at
 * @property integer $updated_at
 * @property integer $created_by
 * @property integer $updated_by
 * @property string $verlock
 *
 * @property \backend\models\Applicant $applicant
 * @property \backend\models\Lookup $approvalStatus
 * @property \backend\models\Lookup $finalStatus
 */
class ApplicantStanding extends \yii\db\ActiveRecord
{
    use \mootensai\relation\RelationTrait;


    /**
    * This function helps \mootensai\relation\RelationTrait runs faster
    * @return array relation names of this model
    */
    public function relationNames()
    {
        return [
            'applicant',
            'approvalStatus',
            'finalStatus'
        ];
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['applicant_id', 'final_status', 'date_final', 'approval_status', 'date_approval', 'created_at', 'updated_at', 'created_by', 'updated_by', 'verlock'], 'integer'],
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
        return 'tx_applicant_standing';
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
            'applicant_id' => 'Applicant ID',
            'title' => 'Title',
            'final_status' => 'Final Status',
            'date_final' => 'Date Final',
            'approval_status' => 'Approval Status',
            'date_approval' => 'Date Approval',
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
    public function getApplicant()
    {
        return $this->hasOne(\backend\models\Applicant::className(), ['id' => 'applicant_id']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getApprovalStatus()
    {
        return $this->hasOne(\backend\models\Lookup::className(), ['id' => 'approval_status']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getFinalStatus()
    {
        return $this->hasOne(\backend\models\Lookup::className(), ['id' => 'final_status']);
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
