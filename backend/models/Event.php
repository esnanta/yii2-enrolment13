<?php

namespace backend\models;

use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

use \backend\models\base\Event as BaseEvent;

use DOMDocument;
use DOMXPath;

/**
 * This is the model class for table "tx_event".
 */
class Event extends BaseEvent
{
    
    public static $path='/images';    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return array_replace_recursive(parent::rules(),
	    [
            [['date_start', 'date_end', 'view_counter', 'created_at', 'updated_at', 'created_by', 'updated_by', 'is_deleted', 'deleted_at', 'deleted_by', 'verlock'], 'integer'],
            [['location', 'content', 'description'], 'string'],
            [['title'], 'string', 'max' => 200],
            [['verlock', 'is_deleted'], 'default', 'value' => '0'],
            [['verlock'], 'mootensai\components\OptimisticLockValidator']
        ]);
    }
    
    public function beforeSave($insert) {
        if (!parent::beforeSave($insert)) {
            return false;
        }

        if ($this->isNewRecord) {
            $this->view_counter         = 0;       
        }   
    }
    
    /**
     *
     */
    public function getUrl()
    {
        return Yii::$app->getUrlManager()->createUrl(['event/view', 'id' => $this->id, 'title' => $this->title]);
    }    
    
    public function behaviors() {
        return [
            [
                'class' => BlameableBehavior::className(),
                'createdByAttribute' => 'created_by',
                'updatedByAttribute' => 'updated_by',
            ],
            'timestamp' => [
                'class' => TimestampBehavior::className(),
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_INSERT => ['created_at', 'updated_at'],
                    ActiveRecord::EVENT_BEFORE_UPDATE => ['updated_at'],
                ],
            ],
        ];
    }     
    
    /**
     * fetch stored image url
     * @return string
     */
    public function getImageUrl() 
    {
        // return a default image placeholder if your source avatar is not found
        $file_name = self::$path.'/default-images-01.jpg';// LOCATION : BACKEND
        return Yii::$app->urlManager->baseUrl . $file_name;        
    }     
    
    public function configureContentImage(){
        $dom = new DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadHTML($this->content);
        $xpath = new DOMXPath($dom);

        foreach ($xpath->query("//img") as $node) {
            $node->setAttribute("class", "img-responsive img-fluid");
        }
        
        return str_replace('%09', '', $dom->saveHtml());        
    }    
    
    public function getCover($html){
        $doc = new DOMDocument();
        libxml_use_internal_errors(true);
        $doc->loadHTML($html);
        $xpath = new DOMXPath($doc);
        
        //$srcVideo   = $xpath->evaluate("string(//iframe/@src)"); 
        $srcImage   = $xpath->evaluate("string(//img/@src)"); 
        
//        if(!empty($srcVideo)){
//            $value = $srcVideo;
//        }
//        else
            
        if(!empty($srcImage)){
            $value = $srcImage;
        }
        else{
            $value = $this->getImageUrl();
        }
        
        return $value;        
    }       
    
    
    /*     * *******************************************************************
      Purpose       : function to truncate text and show read more links.
      Parameters    : @$story_desc : story description
      @$link        : story link
      @$targetFile  : target redirect file name
      @$id          : story id
      Returns       : string
     * ********************************************************************* */

    public function readMore($size=null) {
        /*
         * KEEP TAGS HTML & BODY
         * DELETE OTHER TAGS
         */
        $html = strip_tags($this->content);
        
        /*
         * CUT TEXT
         */        
        $chars = (!empty($size)) ? $size : 150;
        $tmpContent = substr($html, 0, $chars);
        $updateContent = substr($tmpContent, 0, strrpos($tmpContent, ' '));
        $newContent = $updateContent;
        return $newContent;
    }    
}
