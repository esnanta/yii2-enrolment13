<?php

namespace backend\models\base;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\behaviors\BlameableBehavior;

/**
 * This is the base model class for table "tx_comment".
 *
 * @property integer $id
 * @property integer $blog_id
 * @property string $title
 * @property string $email
 * @property string $url
 * @property string $content
 * @property integer $category_status
 * @property integer $publish_status
 * @property integer $created_at
 * @property integer $updated_at
 * @property integer $created_by
 * @property integer $updated_by
 * @property string $verlock
 *
 * @property \backend\models\Blog $blog
 * @property \backend\models\Lookup $categoryStatus
 * @property \backend\models\Lookup $publishStatus
 */
class Comment extends \yii\db\ActiveRecord
{
    use \mootensai\relation\RelationTrait;


    /**
    * This function helps \mootensai\relation\RelationTrait runs faster
    * @return array relation names of this model
    */
    public function relationNames()
    {
        return [
            'blog',
            'categoryStatus',
            'publishStatus'
        ];
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['blog_id', 'category_status'], 'required'],
            [['blog_id', 'category_status', 'publish_status', 'created_at', 'updated_at', 'created_by', 'updated_by', 'verlock'], 'integer'],
            [['content'], 'string'],
            [['title', 'email', 'url'], 'string', 'max' => 100],
            [['verlock'], 'default', 'value' => '0'],
            [['verlock'], 'mootensai\components\OptimisticLockValidator']
        ];
    }

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'tx_comment';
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
            'blog_id' => 'Blog ID',
            'title' => 'Title',
            'email' => 'Email',
            'url' => 'Url',
            'content' => 'Content',
            'category_status' => 'Category Status',
            'publish_status' => 'Publish Status',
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
    public function getBlog()
    {
        return $this->hasOne(\backend\models\Blog::className(), ['id' => 'blog_id']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCategoryStatus()
    {
        return $this->hasOne(\backend\models\Lookup::className(), ['id' => 'category_status']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPublishStatus()
    {
        return $this->hasOne(\backend\models\Lookup::className(), ['id' => 'publish_status']);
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
