<?php

namespace backend\models\base;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\behaviors\BlameableBehavior;

/**
 * This is the base model class for table "tx_blog".
 *
 * @property integer $id
 * @property integer $category_id
 * @property integer $author_id
 * @property string $title
 * @property string $cover
 * @property string $url
 * @property string $content
 * @property string $description
 * @property string $tags
 * @property string $month_period
 * @property integer $publish_status
 * @property integer $pinned_status
 * @property integer $view_counter
 * @property double $rating
 * @property integer $date_issued
 * @property integer $create_time
 * @property integer $update_time
 * @property integer $create_by
 * @property integer $update_by
 * @property string $verlock
 *
 * @property \backend\models\Author $author
 * @property \backend\models\Category $category
 * @property \backend\models\Lookup $pinnedStatus
 * @property \backend\models\Lookup $publishStatus
 * @property \backend\models\Comment[] $comments
 */
class Blog extends \yii\db\ActiveRecord
{
    use \mootensai\relation\RelationTrait;


    /**
    * This function helps \mootensai\relation\RelationTrait runs faster
    * @return array relation names of this model
    */
    public function relationNames()
    {
        return [
            'author',
            'category',
            'pinnedStatus',
            'publishStatus',
            'comments'
        ];
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['category_id', 'title', 'content', 'publish_status'], 'required'],
            [['category_id', 'author_id', 'publish_status', 'pinned_status', 'view_counter', 'date_issued', 'create_time', 'update_time', 'create_by', 'update_by', 'verlock'], 'integer'],
            [['content', 'description', 'tags'], 'string'],
            [['rating'], 'number'],
            [['title'], 'string', 'max' => 150],
            [['cover', 'url'], 'string', 'max' => 300],
            [['month_period'], 'string', 'max' => 6],
            [['verlock'], 'default', 'value' => '0'],
            [['verlock'], 'mootensai\components\OptimisticLockValidator']
        ];
    }

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'tx_blog';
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
            'category_id' => 'Category ID',
            'author_id' => 'Author ID',
            'title' => 'Title',
            'cover' => 'Cover',
            'url' => 'Url',
            'content' => 'Content',
            'description' => 'Description',
            'tags' => 'Tags',
            'month_period' => 'Month Period',
            'publish_status' => 'Publish Status',
            'pinned_status' => 'Pinned Status',
            'view_counter' => 'View Counter',
            'rating' => 'Rating',
            'date_issued' => 'Date Issued',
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
    public function getAuthor()
    {
        return $this->hasOne(\backend\models\Author::className(), ['id' => 'author_id']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCategory()
    {
        return $this->hasOne(\backend\models\Category::className(), ['id' => 'category_id']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPinnedStatus()
    {
        return $this->hasOne(\backend\models\Lookup::className(), ['id' => 'pinned_status']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPublishStatus()
    {
        return $this->hasOne(\backend\models\Lookup::className(), ['id' => 'publish_status']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getComments()
    {
        return $this->hasMany(\backend\models\Comment::className(), ['blog_id' => 'id']);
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
