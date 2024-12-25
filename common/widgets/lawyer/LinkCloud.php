<?php
namespace common\widgets\lawyer;

use common\models\SiteLink as SiteLink;
use yii\base\Widget;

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