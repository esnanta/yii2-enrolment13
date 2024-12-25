<?php
namespace common\widgets\home14;

use backend\models\Comment as Comment;
use common\models\Blog as Blog;
use common\models\Lookup as Lookup;
use Yii;
use yii\base\Widget;

class RecentBlogs extends Widget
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
        $blogs = Blog::find()->where(['publish_status' =>Lookup::getId(Yii::$app->params['LookupToken_Publish'])])->orderBy(['created_at' => SORT_DESC])->limit($this->maxData)->all();
        $countComments=Comment::find()->count();
        return $this->render('_recent_blog', [
            'title' => $this->title,
            'blogs' => $blogs,
            'countComments'=>$countComments
        ]);
    }
}