<?php
namespace common\widgets\lawyer;

use Yii;
use yii\base\Widget;
use backend\models\SiteLink as SiteLink;

class LinkCloud extends Widget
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
        $models = SiteLink::find()->orderBy(['created_at' => SORT_DESC])
                ->limit($this->maxData)->all();
        
        return $this->render('_link_cloud', [
            'title' => $this->title,
            'models' => $models,
        ]);
    }
}