<?php

namespace backend\models;

use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\web\UploadedFile;
use yii\helpers\FileHelper;
use \backend\models\base\ThemeDetail as BaseThemeDetail;

class ThemeDetail extends BaseThemeDetail
{
    public $image;
    public static $path='/uploads/theme';   
    
    /**
     * @inheritdoc
     */ 
    public function rules()
    {
        return [
            //TAMBAHAN
            [['theme_id'], 'required'],
            [['image'], 'file', 'extensions'=>'jpg, gif, png','maxSize' => (500 * 1024), 'tooBig' => 'Limit is 500KB'],                        
            
            [['id','theme_id'], 'integer'],
            [['content', 'description'], 'string'],
            [['title'], 'string', 'max' => 100],
            [['token'], 'string', 'max' => 5],
            [['token'], 'unique'],
            [['id'], 'exist', 'skipOnError' => true, 'targetClass' => Theme::className(), 'targetAttribute' => ['theme_id' => 'id']],
            [['verlock'], 'default', 'value' => '0'],
            [['verlock'], 'mootensai\components\OptimisticLockValidator']            
        ];        
        
    }       
    
    /**
     * fetch stored image file name with complete path 
     * @return string
     */
    public function getImageFile() 
    {
        $directory = str_replace('frontend', 'backend', Yii::getAlias('@webroot')) . self::$path;
        if (!is_dir($directory)) {
            FileHelper::createDirectory($directory, $mode = 0777);      
        }

        return (!empty($this->content)) ? $directory.'/'. $this->content : null;
    }   
    
    /**
     * fetch stored image url
     * @return string
     */
    public function getImageUrl() 
    {
        // return a default image placeholder if your source avatar is not found
        $file_name = isset($this->content) ? $this->content : 'default_user.jpg';
        return Yii::$app->urlManager->baseUrl .self::$path.'/'. $file_name;
    }    
    
    /**
    * Process upload of image
    *
    * @return mixed the uploaded image instance
    */
    public function uploadImage() {
        // get the uploaded file instance. for multiple file uploads
        // the following data will return an array (you may need to use
        // getInstances method)
        $image = UploadedFile::getInstance($this, 'image');

        // if no image was uploaded abort the upload
        if (empty($image)) {
            return false;
        }

        //generate a unique file name
        //$ext = end((explode(".", $image->name)));
        $tmp = explode('.', $image->name);
        $ext = end($tmp);  
        $this->content = Yii::$app->security->generateRandomString().".{$ext}";

        // the uploaded image instance
        return $image;
    }    
    
    /**
    * Process deletion of image
    *
    * @return boolean the status of deletion
    */
    public function deleteImage() {
        $file = $this->getImageFile();

        // check if file exists on server
        if (empty($file) || !file_exists($file)) {
            return false;
        }

        // check if uploaded file can be deleted on server
        if (!unlink($file)) {
            return false;
        }

        // if deletion successful, reset your file attributes
        $this->content = null;
        //$this->title = null;

        return true;
    }        
    
    public static function getByToken($token)
    {
        $model = ThemeDetail::find()->where(['token' => $token])->one();
        return $model;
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
