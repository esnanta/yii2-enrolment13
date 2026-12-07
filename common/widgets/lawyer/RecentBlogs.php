<?php
namespace common\widgets\lawyer;

use common\models\Blog as Blog;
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
        $blogs = Blog::find()->where([
            'publish_status' => Blog::PUBLISH_STATUS_YES,
            'pinned_status' => Blog::PINNED_STATUS_YES
        ])
                ->orderBy(['created_at' => SORT_DESC])
                ->limit($this->maxData)->all();
        
        return $this->render('_recent_blog', [
            'title' => $this->title,
            'blogs' => $blogs,
        ]);
    }
}