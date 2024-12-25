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
    public $file; //ATRIBUTE DOWNLOAD FILE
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
            [['asset'], 'file', 'extensions'=>'pdf', 'maxSize' => (1024 * 1024 * 1), 'tooBig' => 'Limit is 1 Mb'],                    
                
            [['applicant_id', 'event_id', 'document_id', 'quantity', 'document_status', 'created_at', 'updated_at', 'created_by', 'updated_by', 'verlock'], 'integer'],
            [['description'], 'string'],
            [['title'], 'string', 'max' => 100],
            [['file_name'], 'string', 'max' => 200],                
            [['verlock'], 'default', 'value' => '0'],
            [['verlock'], 'mootensai\components\OptimisticLockValidator']         
        ];        
    }

    public static function getArrayDocumentType()
    {
        return [
            //MASTER
            self::DOCUMENT_TYPE_NO     => 'Kosong',
            self::DOCUMENT_TYPE_YES    => 'Ada', 
        ];
    }    
    
    public static function getOneDocumentType($_module = null)
    {
        if($_module)
        {
            $arrayModule = self::getArrayDocumentType();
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
            'event_id'          => Yii::$app->params['Attribute_Event'],
            'document_id'       => Yii::$app->params['Attribute_Document'],
            'title'             => Yii::$app->params['Attribute_Title'],
            'quantity'          => Yii::$app->params['Attribute_Quantity'],
            'file_name'         => Yii::$app->params['Attribute_FileName'],
            'document_status'   => Yii::$app->params['Attribute_Status'],
            'description'       => Yii::$app->params['Attribute_Description'],
            'created_at'        => Yii::$app->params['Attribute_CreatedAt'],
            'updated_at'        => Yii::$app->params['Attribute_UpdatedAt'],
            'created_by'        => Yii::$app->params['Attribute_CreatedBy'],
            'updated_by'        => Yii::$app->params['Attribute_UpdatedBy'],
            'verlock'           => 'Verlock',
        ];
    }
    
    public function beforeSave($insert) {

        if ($this->isNewRecord) {
            $this->document_status  = ApplicantDocument::DOCUMENT_TYPE_NO;
        }
        
        if (!empty($this->file_name)) {
            $this->document_status  = ApplicantDocument::DOCUMENT_TYPE_YES;
        }
        
        if(empty($this->event_id)){
            $this->event_id         = $this->applicant->event_id;
        }
        
        //ATUR HURUF BESAR DI AWAL KATA-KATA
        $this->title    = ucwords($this->title);          
        
        return parent::beforeSave($insert);
    }    
    
    public function downloadFile($path) {
        if (!empty($path)) {
            //header("Content-type:application/pdf"); //for pdf file

            header('Content-Type:text/plain; charset=ISO-8859-15');
            //if you want to read text file using text/plain header
            header('Content-Disposition: attachment; filename="' . basename($path) . '"');
            header('Content-Length: ' . filesize($path));
            readfile($path);
            
            //$this->download_counter = $this->download_counter+1;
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
        $directory = str_replace('frontend', 'backend', Yii::getAlias('@webroot')) . self::$path;
        if (!is_dir($directory)) {
            FileHelper::createDirectory($directory, $mode = 0777);
        }
        return (!empty($this->file_name)) ? $directory.'/'. $this->file_name : '';
    }   
    
    /**
     * fetch stored asset url
     * @return string
     */
    public function getAssetUrl() 
    {
        // return a default image placeholder if your source avatar is not found
        $defaultImage = '/images/no-picture-available-icon-1.jpg';
        $file_name = (!empty($this->file_name)) ? $this->file_name : $defaultImage;
        $directory = str_replace('frontend', 'backend', Yii::getAlias('@webroot')) . self::$path;

        if (file_exists($directory.'/'.$file_name)) {
            $file_parts = pathinfo($directory.'/'.$file_name);
            if($file_parts['extension']=='pdf'){
                Yii::$app->urlManager->baseUrl . self::$path.'/'.$file_name;
            }
            
            return Yii::$app->urlManager->baseUrl . self::$path.'/'.$file_name;
        }
        else{
            return Yii::$app->urlManager->baseUrl . $defaultImage;
        }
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
        $replaceSpace       = str_replace(' ','_', $this->title);
        $replaceSlash       = str_replace('/','_', $replaceSpace);
        $replaceComma       = str_replace(',','_', $replaceSlash);
        $replaceDot         = str_replace('.','_', $replaceComma);
        $title              = $replaceDot;
        $tmp                = explode('.', $asset->name);
        $ext                = end($tmp);          
        $this->file_name    = $this->applicant->record_number.'_'.$title.".{$ext}";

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
        $this->document_status = self::DOCUMENT_TYPE_NO;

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
