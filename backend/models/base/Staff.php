<?php

namespace backend\models\base;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\behaviors\BlameableBehavior;

/**
 * This is the base model class for table "tx_staff".
 *
 * @property integer $id
 * @property integer $employment_id
 * @property string $title
 * @property string $identity_number
 * @property string $initial
 * @property string $phone_number
 * @property integer $gender_status
 * @property string $address
 * @property string $file_name
 * @property string $email
 * @property string $google_plus
 * @property string $instagram
 * @property string $facebook
 * @property string $twitter
 * @property string $description
 * @property integer $create_time
 * @property integer $update_time
 * @property integer $create_by
 * @property integer $update_by
 * @property string $verlock
 *
 * @property \backend\models\Employment $employment
 * @property \backend\models\Lookup $genderStatus
 */
class Staff extends \yii\db\ActiveRecord
{
    use \mootensai\relation\RelationTrait;


    /**
    * This function helps \mootensai\relation\RelationTrait runs faster
    * @return array relation names of this model
    */
    public function relationNames()
    {
        return [
            'employment',
            'genderStatus'
        ];
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['employment_id', 'gender_status', 'create_time', 'update_time', 'create_by', 'update_by', 'verlock'], 'integer'],
            [['address', 'description'], 'string'],
            [['title', 'identity_number', 'email', 'google_plus', 'instagram', 'facebook', 'twitter'], 'string', 'max' => 100],
            [['initial'], 'string', 'max' => 10],
            [['phone_number'], 'string', 'max' => 50],
            [['file_name'], 'string', 'max' => 200],
            [['verlock'], 'default', 'value' => '0'],
            [['verlock'], 'mootensai\components\OptimisticLockValidator']
        ];
    }

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'tx_staff';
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
            'employment_id' => 'Employment ID',
            'title' => 'Title',
            'identity_number' => 'Identity Number',
            'initial' => 'Initial',
            'phone_number' => 'Phone Number',
            'gender_status' => 'Gender Status',
            'address' => 'Address',
            'file_name' => 'File Name',
            'email' => 'Email',
            'google_plus' => 'Google Plus',
            'instagram' => 'Instagram',
            'facebook' => 'Facebook',
            'twitter' => 'Twitter',
            'description' => 'Description',
            'create_time' => 'Create Time',
            'update_time' => 'Update Time',
            'create_by' => 'Create By',
            'update_by' => 'Update By',
            'verlock' => 'Verlock',
        ];
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getEmployment()
    {
        return $this->hasOne(\backend\models\Employment::className(), ['id' => 'employment_id']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getGenderStatus()
    {
        return $this->hasOne(\backend\models\Lookup::className(), ['id' => 'gender_status']);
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
                'createdAtAttribute' => 'create_time',
                'updatedAtAttribute' => 'update_time',
            ],
            'blameable' => [
                'class' => BlameableBehavior::className(),
                'createdByAttribute' => 'create_by',
                'updatedByAttribute' => 'update_by',
            ],
        ];
    }
}
