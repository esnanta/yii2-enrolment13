<?php

namespace backend\models;

use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use yii\web\UploadedFile;
use yii\helpers\FileHelper;

use \backend\models\base\Staff as BaseStaff;

class Staff extends BaseStaff
{
    
    public $image;
    public static $path='/uploads/staff';    
      
    /**
     * @inheritdoc
     */   
    public function rules()
    {
        return [
            //TAMBAHAN
//            [['image'], 'file', 'extensions'=>'jpg, gif, png','maxSize' => (500 * 1024), 'tooBig' => 'Limit is 500KB'],                        
            
            [['employment_id', 'gender_status', 'create_time', 'update_time', 'create_by', 'update_by', 'verlock'], 'integer'],
            [['address', 'description'], 'string'],
            [['title', 'identity_number', 'email', 'google_plus', 'instagram', 'facebook', 'twitter'], 'string', 'max' => 100],
            [['initial'], 'string', 'max' => 10],
            [['phone_number'], 'string', 'max' => 50],
            [['file_name'], 'string', 'max' => 200],
            [['verlock'], 'default', 'value' => '0'],
            [['verlock'], 'mootensai\components\OptimisticLockValidator']         
        ];        
    }    
    
    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id'                => 'ID',
            'employment_id'     => Yii::$app->params['Attribute_Employment'],
            'title'             => Yii::$app->params['Attribute_Title'],
            'identity_number'   => Yii::$app->params['Attribute_IdentityNumber'],
            'initial'           => Yii::$app->params['Attribute_Initial'],
            'phone_number'      => Yii::$app->params['Attribute_PhoneNumber'],
            'gender_status'     => Yii::$app->params['Attribute_GenderStatus'],
            'address'           => Yii::$app->params['Attribute_Address'],
            'file_name'         => 'File Name',
            'email'             => 'Email',
            'google_plus'       => 'Google Plus',
            'instagram'         => 'Instagram',
            'facebook'          => 'Facebook',
            'twitter'           => 'Twitter',
            'description'       => Yii::$app->params['Attribute_Description'],
            'create_time'       => Yii::$app->params['Attribute_CreateTime'],
            'update_time'       => Yii::$app->params['Attribute_UpdateTime'],
            'create_by'         => Yii::$app->params['Attribute_CreateBy'],
            'update_by'         => Yii::$app->params['Attribute_UpdateBy'],
            'verlock'           => 'Verlock',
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
        return isset($this->file_name) ? $directory.'/'. $this->file_name : null;
    }   
    
    /**
     * fetch stored image url
     * @return string
     */
    public function getImageUrl() 
    {
        // return a default image placeholder if your source avatar is not found
        $file_name = isset($this->file_name) ? $this->file_name : 'default_user.jpg';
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

        // store the source file name
        if($this->title==''){
            $this->title = $image->name;
        }
        
        // generate a unique file name
        //$ext = end((explode(".", $image->name)));
        $tmp = explode('.', $image->name);
        $ext = end($tmp);  
        $this->file_name = Yii::$app->security->generateRandomString().".{$ext}";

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
        $this->file_name = null;
        $this->title = null;

        return true;
    }          
    
    public function getUrl()
    {
        return Yii::$app->getUrlManager()->createUrl(['staff/view', 'id' => $this->id, 'title' => $this->title]);
    }    
    
    //https://code.tutsplus.com/tutorials/how-to-program-with-yii2-timestamp-behavior--cms-23329    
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
