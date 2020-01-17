<?php
namespace common\widgets;

use Yii;
use yii\base\Widget;
use backend\models\Blog as Blog;
use backend\models\Comment as Comment;
use backend\models\Lookup as Lookup;

class Unify196RecentBlogs extends Widget
{
    public $title;
    public $maxData = 5;

    public function init()
    {
        parent::init();

        if ($this->title === null) {
            $this->title = 'title';
        }
    }

    public function run()
    {
        $blogs = Blog::find()->where(['publish_status' =>Lookup::getId(Yii::$app->params['LookupToken_Publish'])])->orderBy(['create_time' => SORT_DESC])->limit($this->maxData)->all();
        $countComments=Comment::find()->count();
        return $this->render('_unify196_recent_blog', [
            'title' => $this->title,
            'blogs' => $blogs,
            'countComments'=>$countComments
        ]);
    }
}