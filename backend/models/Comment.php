<?php

namespace backend\models;

use Yii;
use yii\db\ActiveRecord;
use \backend\models\base\Comment as BaseComment;


class Comment extends BaseComment
{
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return array_replace_recursive(parent::rules(),
	    [
            [['blog_id', 'category_status'], 'required'],
            [['blog_id', 'category_status', 'publish_status', 'create_time', 'update_time', 'create_by', 'update_by', 'verlock'], 'integer'],
            [['content'], 'string'],
            [['title', 'email', 'url'], 'string', 'max' => 100],
            [['verlock'], 'default', 'value' => '0'],
            [['verlock'], 'mootensai\components\OptimisticLockValidator']
        ]);
    }    
    
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'blog_id' => 'Blog ID',
            'title' => 'Author',
            'email' => 'Email',
            'url' => 'Url',
            'content' => 'Content',
            'category_status' => 'Category Status',
            'publish_status' => 'Publish Status',
            'create_time' => 'Create Time',
            'update_time' => 'Update Time',
            'create_by' => 'Create By',
            'update_by' => 'Update By',
            'verlock' => 'Verlock',
        ];
    }    
    
    public function getAuthorLink()
    {
        if(!empty($this->url))
            return Html::a(Html::encode($this->title), $this->url);
        else
            return Html::encode($this->title);
    }

    public function getUrl($blog=null)
    {
        if($blog === null)
            $blog = $this->blog_id;
        return $blog->url . '#c' . $this->id;
    }

    public static  function findRecentComments($limit=10)
    {
        return self::find()->joinWith('blog')->where([
            'tx_comment.publish_status' => Lookup::getId(Yii::$app->params['LookupToken_Publish']),
            'tx_blog.publish_status' => Lookup::getId(Yii::$app->params['LookupToken_Publish']),
        ])->orderBy([
            'create_time' => SORT_DESC
        ])->limit($limit)->all();
    }    
    
    
  
    
//https://code.tutsplus.com/tutorials/how-to-program-with-yii2-timestamp-behavior--cms-23329    
    public function behaviors() {
        return [
            'timestamp' => [
                'class' => 'yii\behaviors\TimestampBehavior',
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_INSERT => ['create_time', 'update_time'],
                    ActiveRecord::EVENT_BEFORE_UPDATE => ['update_time'],
                ],
            ],
        ];
    }
}
