<?php

namespace backend\models;

use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\web\UploadedFile;
use yii\helpers\FileHelper;

use backend\models\base\ApplicantDocument as BaseApplicantDocument;

/**
 * This is the model class for table "tx_applicant_document".
 */
class ApplicantDocument extends BaseApplicantDocument
{
    
    public $asset;
    
    //HANYA UNTUK INFO DI VIEW BACKEND
    public $file;
    public $url;
    //END HANYA UNTUK INFO DI VIEW BACKEND    
    
    
    public static $path='/uploads/document';

    const DOCUMENT_TYPE_NO      = 1; 
    const DOCUMENT_TYPE_YES     = 2; 
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
                
            //TAMBAHAN
            [['asset'], 'file', 'maxSize' => (700 * 1024), 'tooBig' => 'Limit is 700 KB'],                    
                
            [['applicant_id', 'document_id', 'quantity', 'document_status', 'create_time', 'update_time', 'create_by', 'update_by', 'verlock'], 'integer'],
            [['description'], 'string'],
            [['title'], 'string', 'max' => 100],
            [['file_name'], 'string', 'max' => 200],                
            [['verlock'], 'default', 'value' => '0'],
            [['verlock'], 'mootensai\components\OptimisticLockValidator']         
        ];        
    }

    public static function getArrayModule()
    {
        return [
            //MASTER
            self::DOCUMENT_TYPE_NO     => 'Belum',
            self::DOCUMENT_TYPE_YES    => 'Sudah', 
        ];
    }    
    
    public static function getOneModule($_module = null)
    {
        if($_module)
        {
            $arrayModule = self::getArrayModule();
            $returnValue = 'NULL';
            
            switch ($_module) {
                case ($_module == self::DOCUMENT_TYPE_NO):
                    $returnValue = '<span class="label label-danger">'.$arrayModule[$_module].'</span>';
                    break; 
                case ($_module == self::DOCUMENT_TYPE_YES):
                    $returnValue = '<span class="label label-success">'.$arrayModule[$_module].'</span>';
                    break;                    
                default:
                    $returnValue = '<span class="label label-default">'.$arrayModule[$_module].'</span>';                
            }
            
            return $returnValue;            
        }
        else
            return;
    }        
      
    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id'                => 'ID',
            'applicant_id'      => Yii::$app->params['Attribute_Applicant'],
            'document_id'       => Yii::$app->params['Attribute_Document'],
            'title'             => Yii::$app->params['Attribute_Title'],
            'quantity'          => Yii::$app->params['Attribute_Quantity'],
            'file_name'         => Yii::$app->params['Attribute_FileName'],
            'document_status'   => Yii::$app->params['Attribute_Status'],
            'description'       => Yii::$app->params['Attribute_Description'],
            'create_time'       => Yii::$app->params['Attribute_CreateTime'],
            'update_time'       => Yii::$app->params['Attribute_UpdateTime'],
            'create_by'         => Yii::$app->params['Attribute_CreateBy'],
            'update_by'         => Yii::$app->params['Attribute_UpdateBy'],
            'verlock'           => 'Verlock',
        ];
    }
    
    public function beforeSave($insert) {
        if (!parent::beforeSave($insert)) {
            return false;
        }

        if ($this->isNewRecord) {
            $this->document_status  = ApplicantDocument::DOCUMENT_TYPE_NO;
        }
        
        //ATUR HURUF BESAR DI AWAL KATA-KATA
        $this->title    = ucwords($this->title);          
        
        return true;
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
        return isset($this->file_name) ? $directory.'/'. $this->file_name : null;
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
        return Yii::$app->getUrlManager()->createUrl(['applicant-document/view', 'id' => $this->id, 'title' => $this->title]);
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
