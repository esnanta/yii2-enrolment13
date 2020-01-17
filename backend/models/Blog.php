<?php

namespace backend\models;

use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\helpers\Html;
use yii\helpers\FileHelper;
use backend\models\Lookup as Lookup;
use \backend\models\base\Blog as BaseBlog;
use backend\models\Author;

use common\helper\Helper;

use DOMDocument;
use DOMXPath;

class Blog extends BaseBlog
{
    public static $path='/images';
    private $_oldTags;
    
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        
        return [
            [['category_id', 'title', 'content'], 'required'],
            [['category_id', 'author_id', 'publish_status', 'pinned_status', 'view_counter', 'date_issued', 'create_time', 'update_time', 'create_by', 'update_by'], 'integer'],
            [['content', 'description'], 'string'],
            [['tags'], 'safe'],
            [['rating'], 'number'],
            [['title'], 'string', 'max' => 150],
            [['cover', 'url'], 'string', 'max' => 300],
            [['month_period'], 'string', 'max' => 6],
            [['author_id'], 'exist', 'skipOnError' => true, 'targetClass' => Author::className(), 'targetAttribute' => ['author_id' => 'id']],
            [['category_id'], 'exist', 'skipOnError' => true, 'targetClass' => Category::className(), 'targetAttribute' => ['category_id' => 'id']],
            [['pinned_status'], 'exist', 'skipOnError' => true, 'targetClass' => Lookup::className(), 'targetAttribute' => ['pinned_status' => 'id']],
            [['publish_status'], 'exist', 'skipOnError' => true, 'targetClass' => Lookup::className(), 'targetAttribute' => ['publish_status' => 'id']],
            [['verlock'], 'default', 'value' => '0'],
            [['verlock'], 'mootensai\components\OptimisticLockValidator']         
        ];        
        
        
    }
    
    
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
            'comments',
            
            'user' // TAMBAHAN
        ];
    }    

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'category_id'       => Yii::$app->params['Attribute_Category'],
            'author_id'         => Yii::$app->params['Attribute_Author'],
            'title'             => Yii::$app->params['Attribute_Title'],
            'cover'             => Yii::$app->params['Attribute_Cover'],
            'url'               => 'Url',
            'content'           => Yii::$app->params['Attribute_Content'],
            'description'       => Yii::$app->params['Attribute_Description'],
            'tags'              => 'Tags',
            'month_period'      => Yii::$app->params['Attribute_MonthPeriod'],
            'publish_status'    => Yii::$app->params['Attribute_PublishStatus'],
            'pinned_status'     => Yii::$app->params['Attribute_PinnedStatus'],
            'view_counter'      => 'View Counter',
            'rating'            => 'Rating',
            'date_issued'       => Yii::$app->params['Attribute_DateIssued'],
            'create_time'       => Yii::$app->params['Attribute_CreateTime'],
            'update_time'       => Yii::$app->params['Attribute_UpdateTime'],
            'create_by'         => Yii::$app->params['Attribute_CreateBy'],
            'update_by'         => Yii::$app->params['Attribute_UpdateBy'],
            'verlock'           => 'Verlock',
        ];
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getUser()
    {
        return $this->hasOne(\backend\models\User::className(), ['id' => 'create_by']);
    }    
    
    public function beforeSave($insert) {
        if (!parent::beforeSave($insert)) {
            return false;
        }

        if ($this->isNewRecord) {
            $this->view_counter         = 0;
            $this->publish_status       = Lookup::getId(Yii::$app->params['LookupToken_Draft']);  
            $this->pinned_status        = Lookup::getId(Yii::$app->params['LookupToken_NO']);            
        }        

        if(empty($this->date_issued)){
            $this->date_issued          = $this->create_time;
        }        
        
        $this->date_issued              = Helper::setDateToNoon($this->date_issued);
        $this->month_period             = Helper::getMonthPeriod($this->date_issued);
        
        return true;
    }

    public function getCommentsCount()
    {
        return $this->hasMany(Comment::className(), ['blog_id' => 'id'])->count('id');
    }

    /**
     * After save.
     *
     */
    public function afterSave($insert, $changedAttributes)
    {
        parent::afterSave($insert, $changedAttributes);
        // add your code here
        Tag::updateFrequency($this->_oldTags, $this->tags);
    }

    /**
     * After save.
     *
     */
    public function afterDelete()
    {
        parent::afterDelete();
        // add your code here
        Tag::updateFrequencyOnDelete($this->_oldTags);
    }

    /**
     * This is invoked when a record is populated with data from a find() call.
     */
    public function afterFind()
    {
        parent::afterFind();
        $this->_oldTags = $this->tags;
    }


    /**
     *
     */
    public function getUrl()
    {
        return Yii::$app->getUrlManager()->createUrl(['blog/view', 'id' => $this->id, 'title' => $this->title]);
    }

    /**
     *
     */
    public function setPublishUrl()
    {
        $value = ($this->publish_status == Lookup::getId(Yii::$app->params['LookupToken_Draft'])) ? 
                '<span class="btn btn-primary">Set As Publish</span>' : 
                '<span class="btn btn-default">Set As Draft</span>';        
        return Html::a($value, Yii::$app->getUrlManager()->createUrl(['blog/publish','id'=>$this->id]));
    }    
    
    public function setPinUrl()
    {
        $value = ($this->pinned_status == Lookup::getId(Yii::$app->params['LookupToken_NO'])) ? 
                '<span class="btn btn-success">Set As Pinned</span>' : 
                '<span class="btn btn-danger">Set As Unpinned</span>';        
        return Html::a($value, Yii::$app->getUrlManager()->createUrl(['blog/pinned','id'=>$this->id]));
    }      
    
    /**
     *
     */
    public function getTagLinks()
    {
        $links = [];
        foreach(Tag::string2array($this->tags) as $tag){
            $links[] = Html::a($tag, Yii::$app->getUrlManager()->createUrl(['blog/index', 'tag'=>$tag]));
        }
        return $links;
    }

    /**
     *
     */
    public function getTagLinksWithBadge()
    {
        $links = [];
        foreach(Tag::string2array($this->tags) as $tag){
            $links[] = Html::a('<span class="badge badge-primary">'.$tag.'</span>', Yii::$app->getUrlManager()->createUrl(['blog/index', 'tag'=>$tag]));
        }
        return $links;
    }    
    /**
     * comment need approval
     */
    public function addComment($comment)
    {
        if(Yii::$app->user->isGuest==false){
            $author = Author::find()->where(['user_id'=>Yii::$app->user->id])->one();
            $comment->title = $author->title;
            $comment->email = $author->email;
            $comment->url = $author->file_name;
        }
        $comment->category_status = Lookup::getId(Yii::$app->params['LookupToken_Blog']);
        $comment->publish_status = Lookup::getId(Yii::$app->params['LookupToken_Draft']);
        $comment->blog_id = $this->id;
        return $comment->save();
    }        
    
    /**
     * fetch stored image file name with complete path 
     * @return string
     */
    public function getImageFile() 
    {
        $directory = Yii::getAlias('@webroot') . self::$path;
        if (!is_dir($directory)) {
            FileHelper::createDirectory($directory, $mode = 0777);      
        }
        return $directory;
    }     
    
    public function getLabel(){
        $checkDatediff = time() - $this->create_time;
        $diffValue = floor($checkDatediff/(60*60*24));             
        
        $value = '';
        
        if($diffValue <= 6){
            $value = '<span class="badge badge-blue rounded-2x">NEW</span>';
        }
        elseif($diffValue <= 6 && $this->view_counter >=50){
            $value = '<span class="badge badge-red rounded-2x">HOT</span>';
        }        
        return $value;
    }
    
    /**
     * fetch stored image url
     * @return string
     */
    public function getImageUrl() 
    {
        // return a default image placeholder if your source avatar is not found
        $file_name = 'default-images-02.jpg';// LOCATION : BACKEND
        return Yii::$app->urlManager->baseUrl .self::$path.'/'. $file_name;
    }      
    
    /**
     * fetch stored image url
     * @return string
     */
    public function getDefaultAuthorImage() 
    {
        // return a default image placeholder if your source avatar is not found
        $file_name = 'if_skype2512x512_197582.png';
        return Yii::$app->urlManager->baseUrl .self::$path.'/'. $file_name;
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
        $html = strip_tags($this->content,'<html>,<body>');
        
        /*
         * CUT TEXT
         */        
        $chars = (!empty($size)) ? $size : 150;
        $tmpContent = substr($html, 0, $chars);
        $updateContent = substr($tmpContent, 0, strrpos($tmpContent, ' '));
        $newContent = $updateContent;
        return $newContent;
    }

    public function getLabelPublish(){
        $label = '<span class="label label-success">'.$this->publishStatus->title.'</span>';
        if($this->publish_status== Lookup::getId(Yii::$app->params['LookupToken_Draft'])){
            $label = '<span class="label label-danger">'.$this->publishStatus->title.'</span>';
        }
        return $label;
    }
    
    public function getLabelPinned(){
        $label = '<span class="label label-success">'.$this->pinnedStatus->title.'</span>';
        if($this->pinned_status== Lookup::getId(Yii::$app->params['LookupToken_NO'])){
            $label = '<span class="label label-danger">'.$this->pinnedStatus->title.'</span>';
        }
        return $label;
    }    
    
    /**
     * fetch stored image file name with complete path 
     * @return string
     */
    public function getImageDirectory() 
    {
        $directory = Yii::getAlias('@webroot') . self::$path;
        if (!is_dir($directory)) {
            FileHelper::createDirectory($directory, $mode = 0777);      
        }
        
        return isset($directory) ? $directory.'/' : null;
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
    
    /**
    * Process deletion of image
    *
    * @return boolean the status of deletion
    */
    public function deleteImage() {
        
        $file = $this->getImageDirectory();
        
        $dom = new \DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadHTML($this->content);
        $xpath = new \DOMXPath($dom);

        foreach ($xpath->query("//img") as $node) {

            $poolNode = $node->getAttribute('src');
            if (strpos($poolNode, 'blog/') !== false) {
                
                $image = substr($poolNode, strpos($poolNode, 'blog/'));
                
                $file = $file.str_replace('blog/', '', $image);
                
                file_exists($file) ? unlink($file) : '' ;
            }
        }        
    }        
    
    public function configureContentImage(){
        $dom = new DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadHTML($this->content);
        $xpath = new DOMXPath($dom);

        foreach ($xpath->query("//img") as $node) {
            $node->setAttribute("class", "img-responsive");
        }
        
        return str_replace('%09', '', $dom->saveHtml());        
    }
    
    public function configureContentTable(){
        $dom = new DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadHTML($this->content);
        $xpath = new DOMXPath($dom);

        foreach ($xpath->query("//table") as $node) {
            //UNTUK SETIAP TAG IMAGE, PASANGKAN STYLE CLASS-NYA
            $node->setAttribute("class", "table table-striped");
            $node->setAttribute("style", "");
        }    
        
        return str_replace('%09', '', $dom->saveHtml());        
    }    
    
    
    public static function countByMonthPeriod($year,$month){
   
        $monthPeriod = (strlen($month) > 1) ?  $month : '0'.$month;
        
        $query  = Blog::find()->where(['month_period'=>$monthPeriod.$year]);    
          
        $queryCount = $query->asArray()->count();
        return (!empty($queryCount)) ? $queryCount: 0 ;         

    }    
    
    public static function getCounterByMonthPeriod($year,$month){
   
        $monthPeriod = (strlen($month) > 1) ?  $month : '0'.$month;
        
        $query  = Blog::find()->where(['month_period'=>$monthPeriod.$year]);    
          
        $queryCount = $query->sum('view_counter');
        return (!empty($queryCount)) ? $queryCount: 0 ;         

    }    

    public function behaviors() {
        return [
            [
                'class' => BlameableBehavior::className(),
                'createdByAttribute' => 'create_by',
                'updatedByAttribute' => 'update_by',
            ],
            'timestamp' => [
                'class' => TimestampBehavior::className(),
                'attributes' => [
                    ActiveRecord::EVENT_BEFORE_INSERT => ['create_time', 'update_time'],
                    ActiveRecord::EVENT_BEFORE_UPDATE => ['update_time'],
                ],
            ],
        ];
    }     
}
