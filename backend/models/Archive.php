<?php

namespace backend\models;

use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\web\UploadedFile;
use yii\helpers\FileHelper;

use \backend\models\base\Archive as BaseArchive;

/**
 * This is the model class for table "tx_archive".
 */
class Archive extends BaseArchive
{
    
    public $asset;
    
    //HANYA UNTUK INFO DI VIEW BACKEND
    public $file;
    public $url;
    //END HANYA UNTUK INFO DI VIEW BACKEND
    
    public static $path='/uploads/archive';
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            
            //TAMBAHAN
            [['asset'], 'file', 'maxSize' => (5000 * 1024), 'tooBig' => 'Limit is 5MB'],            
                        
            
            [['size', 'download_counter', 'created_at', 'updated_at', 'created_by', 'updated_by', 'is_deleted', 'deleted_at', 'deleted_by', 'verlock'], 'integer'],
            [['description'], 'string'],
            [['title', 'file_name'], 'string', 'max' => 200],
            [['archive_url'], 'string', 'max' => 500],
            [['mime_type'], 'string', 'max' => 100],
            [['verlock', 'is_deleted'], 'default', 'value' => '0'],
            [['verlock'], 'mootensai\components\OptimisticLockValidator']            
        ];
    }
	
    public function downloadFile($path) {
        if (!empty($path)) {
            //header("Content-type:application/pdf"); //for pdf file

            header('Content-Type:text/plain; charset=ISO-8859-15');
            //if you want to read text file using text/plain header
            header('Content-Disposition: attachment; filename="' . basename($path) . '"');
            header('Content-Length: ' . filesize($path));
            readfile($path);
            
            $this->download_counter = $this->download_counter+1;
            $this->save();
                    
            Yii::app()->end();
        }
    }    
    
    /**
     * fetch stored asset file name with complete path 
     * @return string
     */
    public function getAssetFile() 
    {
        $directory = Yii::getAlias('@webroot') . self::$path;
        if (!is_dir($directory)) {
            FileHelper::createDirectory($directory, $mode = 0777);      
        }
        return (!empty($this->file_name)) ? $directory.'/'. $this->file_name : null;
    }   
    
    /**
     * fetch stored asset url
     * @return string
     */
    public function getAssetUrl() 
    {
        // return a default asset placeholder if your source avatar is not found
        $file_name = isset($this->file_name) ? $this->file_name : 'default_user.jpg';
        return Yii::$app->urlManager->baseUrl .self::$path.'/'. $file_name;
    }    
    
    /**
    * Process upload of asset
    *
    * @return mixed the uploaded asset instance
    */
    public function uploadAsset() {
        // get the uploaded file instance. for multiple file uploads
        // the following data will return an array (you may need to use
        // getInstances method)
        $asset = UploadedFile::getInstance($this, 'asset');

        // if no asset was uploaded abort the upload
        if (empty($asset)) {
            return false;
        }

        // store the source file name
        if($this->title==''){
            $this->title = $asset->name;
        }
        
        // generate a unique file name
        //$ext = end((explode(".", $asset->name)));
        $tmp = explode('.', $asset->name);
        $ext = end($tmp);          
        $this->file_name = Yii::$app->security->generateRandomString().".{$ext}";

        // the uploaded asset instance
        return $asset;
    }    
    
    /**
    * Process deletion of asset
    *
    * @return boolean the status of deletion
    */
    public function deleteAsset() {
        $file = $this->getAssetFile();

        // check if file exists on server
        if (empty($file) || !file_exists($file)) {
            return false;
        }

        // check if uploaded file can be deleted on server
        if (!unlink($file)) {
            return false;
        }

        // if deletion successful, reset your file attributes
        $this->file_name = null;
        $this->title = null;

        return true;
    }    
    
    /**
     *
     */
    public function getUrl()
    {
        return Yii::$app->getUrlManager()->createUrl(['archive/view', 'id' => $this->id, 'title' => $this->title]);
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
    
}
