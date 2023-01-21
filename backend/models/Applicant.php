<?php

namespace backend\models;

use Yii;
use backend\models\base\Applicant as BaseApplicant;
use backend\models\ApplicantAlmamater;
use backend\models\ApplicantFamily;
use backend\models\ApplicantGrade;
use backend\models\Counter;
use backend\models\Course;
use backend\models\Event;

use common\helper\Helper as Helper;

use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

use yii\web\UploadedFile;
use yii\helpers\FileHelper;

/**
 * This is the model class for table "tx_applicant".
 */
class Applicant extends BaseApplicant
{

    public $image;
    public $url;
    public static $path='/uploads/applicant';

    const GENDER_STATUS_MALE            = 1;
    const GENDER_STATUS_FEMALE          = 2;

    const BLOOD_TYPE_A                  = 1;
    const BLOOD_TYPE_B                  = 2;
    const BLOOD_TYPE_AB                 = 3;
    const BLOOD_TYPE_O                  = 4;

    const CHILD_STATUS_BIOLOGICAL       = 1;
    const CHILD_STATUS_STEP             = 2;
    const CHILD_STATUS_ADOPTED          = 3;

    const FINAL_STATUS_NO               = 1;
    const FINAL_STATUS_YES              = 2;

    const APPROVAL_STATUS_UNCONFIRM     = 1;
    const APPROVAL_STATUS_APPROVE       = 2;
    const APPROVAL_STATUS_REJECT        = 3;
  
    const CITIZENSHIP_STATUS_WNI        = 1;
    const CITIZENSHIP_STATUS_WNA        = 2;
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            //TAMBAHAN
            [['image'], 'file', 'extensions' => 'jpg, gif, png, jpeg', 'maxSize' => (1024 * 1024), 'tooBig' => 'Limit is 1Mb'],

            [['event_id', 'user_id', 'gender_status', 'date_birth', 'religion_id', 'citizenship_status', 'blood_type', 'height', 'weight', 'head_circle', 'number_of_sibling', 'number_of_dependent', 'number_of_step_sibling', 'birth_order', 'child_status', 'final_status', 'date_final', 'approval_status', 'date_approval', 'approved_by', 'created_at', 'updated_at', 'created_by', 'updated_by', 'verlock'], 'integer'],
            [['hobby', 'illness', 'disability', 'description'], 'string'],
            [['record_number'], 'string', 'max' => 15],
            [['family_card_number', 'identity_number', 'birth_certificate_number', 'birth_place', 'address_street', 'address_village', 'address_sub_district', 'address_city', 'address_province', 'phone_number'], 'string', 'max' => 50],
            [['title', 'nick_name', 'email', 'native_language', 'file_name'], 'string', 'max' => 100],
            [['verlock'], 'default', 'value' => '0'],
            [['verlock'], 'mootensai\components\OptimisticLockValidator']
        ];
    }

    public function beforeSave($insert) {
        
        if ($this->isNewRecord) {
            $this->final_status = self::FINAL_STATUS_NO;
            $this->approval_status = self::APPROVAL_STATUS_UNCONFIRM;
        }        

        if(empty($this->record_number)) {
            $this->record_number = Counter::getSerialNumber('MBA');
        }

        if(empty($this->event_id)){
            $event = Event::find()->where(['is_active'=> Event::IS_ACTIVE_ENABLED])->one();
            $this->event_id = $event->id;
        }
        
        if(empty($this->email)) {
            $this->email = $this->user->email;
        }

        $this->date_birth = Helper::setDateToNoon($this->date_birth);

        //ATUR HURUF BESAR DI AWAL KATA-KATA
        $this->title                    = ucwords($this->title);
        $this->nick_name                = ucwords($this->nick_name);
        $this->birth_place              = ucwords($this->birth_place);
        $this->address_street           = ucwords($this->address_street);
        $this->address_village          = ucwords($this->address_village);
        $this->address_sub_district     = ucwords($this->address_sub_district);
        $this->address_city             = ucwords($this->address_city);
        $this->address_province         = ucwords($this->address_province);
        $this->hobby                    = ucwords($this->hobby);
        $this->native_language          = ucwords($this->native_language);
        $this->illness                  = ucwords($this->illness);
        $this->disability               = ucwords($this->disability);

        return parent::beforeSave($insert);
    }
    
    /**
    * This function helps \mootensai\relation\RelationTrait runs faster
    * @return array relation names of this model
    */
    public function relationNames()
    {
        return [
            'event',
            'religion',
            'user',
            'applicantAlmamaters',
            'applicantDocuments',
            'applicantFamilies',
            'applicantGrades'
        ];
    }

    public function getUser()
    {
        return $this->hasOne(\backend\models\User::className(), ['id' => 'user_id']);
    }
    
    public function addChildData(){
        $transaction = \Yii::$app->db->beginTransaction();
        try {  
            $applicantAlmamater = new ApplicantAlmamater();
            $applicantAlmamater->applicant_id = $this->id;
            $applicantAlmamater->save();      

            $applicantFamilyFather                  = new ApplicantFamily();
            $applicantFamilyFather->applicant_id    = $this->id;
            $applicantFamilyFather->family_type     = ApplicantFamily::FAMILY_TYPE_FATHER;
            $applicantFamilyFather->save();            

            $applicantFamilyMother                  = new ApplicantFamily();
            $applicantFamilyMother->applicant_id    = $this->id;
            $applicantFamilyMother->family_type     = ApplicantFamily::FAMILY_TYPE_MOTHER;
            $applicantFamilyMother->save();  

            $applicantFamilyGuardian                = new ApplicantFamily();
            $applicantFamilyGuardian->applicant_id  = $this->id;
            $applicantFamilyGuardian->family_type   = ApplicantFamily::FAMILY_TYPE_GUARDIAN;
            $applicantFamilyGuardian->save();


            $semesters  = Semester::find()->orderBy(['sequence'=>SORT_ASC])->all();
            $courses    = Course::find()->orderBy(['sequence'=>SORT_ASC])->all();

            foreach ($semesters as $semesterModel) {
                foreach ($courses as $courseModel) {
                    $applicantGrade                   = new ApplicantGrade();
                    $applicantGrade->applicant_id     = $this->id;
                    $applicantGrade->course_id        = $courseModel->id;
                    $applicantGrade->title            = $courseModel->title;
                    $applicantGrade->semester_id      = $semesterModel->id;
                    $applicantGrade->grade            = 0;
                    $applicantGrade->save();
                }                   
            } 

            $documents = Document::find()->orderBy(['sequence'=>SORT_ASC])->all();
            foreach ($documents as $documentModel) {
                $applicantDocument                  = new ApplicantDocument();
                $applicantDocument->applicant_id    = $this->id;
                $applicantDocument->document_id     = $documentModel->id;
                $applicantDocument->document_status = Document::APPROVAL_STATUS_UNCONFIRM;
                $applicantDocument->save();
            }
            
            $transaction->commit();
        } 
        catch (\Exception $e) {
            $transaction->rollBack();
            throw $e;
        } 
        catch (\Throwable $e) {
            $transaction->rollBack();
            throw $e;
        }        
    }
    
    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id'                        => 'ID',
            'user_id'                   => Yii::$app->params['Attribute_User'],
            'event_id'                  => Yii::$app->params['Attribute_Event'],
            'record_number'             => Yii::$app->params['Attribute_RecordNumber'],
            'family_card_number'        => Yii::$app->params['Attribute_FamilyCardNumber'],
            'identity_number'           => Yii::$app->params['Attribute_IdentityNumber'],
            'birth_certificate_number'  => Yii::$app->params['Attribute_BirthCertificateNumber'],
            
            'title'                     => Yii::$app->params['Attribute_Title'],
            'nick_name'                 => Yii::$app->params['Attribute_NickName'],
            'email'                     => Yii::$app->params['Attribute_Email'],
            'gender_status'             => Yii::$app->params['Attribute_GenderStatus'],
            'birth_place'               => Yii::$app->params['Attribute_BirthPlace'],
            'date_birth'                => Yii::$app->params['Attribute_DateBirth'],
            'religion_id'               => Yii::$app->params['Attribute_Religion'],
            'citizenship_status'        => Yii::$app->params['Attribute_Citizenship'],
            'address_street'            => Yii::$app->params['Attribute_AddressStreet'],
            'address_village'           => Yii::$app->params['Attribute_AddressVillage'],
            'address_sub_district'      => Yii::$app->params['Attribute_AddressSubDistrict'],
            'address_city'              => Yii::$app->params['Attribute_AddressCity'],
            'address_province'          => Yii::$app->params['Attribute_AddressProvince'],
            'phone_number'              => Yii::$app->params['Attribute_PhoneNumber'],
            'hobby'                     => Yii::$app->params['Attribute_Hobby'],
            'blood_type'                => Yii::$app->params['Attribute_BloodType'],

            'number_of_dependent'       => Yii::$app->params['Attribute_Dependent'],
            'number_of_sibling'         => Yii::$app->params['Attribute_Sibling'],
            'number_of_step_sibling'    => Yii::$app->params['Attribute_StepSibling'],
            'birth_order'               => Yii::$app->params['Attribute_BirthOrder'],
            'child_status'              => Yii::$app->params['Attribute_ChildStatus'],
            'native_language'           => Yii::$app->params['Attribute_NativeLanguage'],

            'height'                    => Yii::$app->params['Attribute_Height'],
            'weight'                    => Yii::$app->params['Attribute_Weight'],
            'head_circle'               => Yii::$app->params['Attribute_HeadCircle'],
            'illness'                   => Yii::$app->params['Attribute_Illness'],
            'disability'                => Yii::$app->params['Attribute_Disability'],
            'file_name'                 => Yii::$app->params['Attribute_FileName'],

            'final_status'              => Yii::$app->params['Attribute_FinalStatus'],
            'date_final'                => Yii::$app->params['Attribute_DateFinal'],
            'approval_status'           => Yii::$app->params['Attribute_ApprovalStatus'],
            'date_approval'             => Yii::$app->params['Attribute_DateApproval'],
            'approved_by'               => Yii::$app->params['Attribute_ApprovedBy'],

            'description'               => Yii::$app->params['Attribute_Description'],
            'created_at'                => Yii::$app->params['Attribute_CreatedAt'],
            'updated_at'                => Yii::$app->params['Attribute_UpdatedAt'],
            'created_by'                => Yii::$app->params['Attribute_CreatedBy'],
            'updated_by'                => Yii::$app->params['Attribute_UpdatedBy'],
            'verlock'                   => 'Verlock',
        ];
    }

    /**
     *
     */
    public function getUrl()
    {
        return Yii::$app->getUrlManager()->createUrl(['applicant/view', 'id' => $this->id, 'title' => $this->title]);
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
        return (!empty($this->file_name)) ? $directory.'/'. $this->file_name : '';
    }

    /**
     * fetch stored image url
     * @return string
     */
    public function getImageUrl()
    {
        // return a default image placeholder if your source avatar is not found
        $file_name = isset($this->file_name) ? self::$path.'/'.$this->file_name : '/themes/home8/img/team/img32-md.jpg';
        return Yii::$app->urlManager->baseUrl . $file_name;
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

        // generate a unique file name
        //$ext = end((explode(".", $image->name)));
        $tmp = explode('.', $image->name);
        $ext = end($tmp);
        
        //$this->file_name = Yii::$app->security->generateRandomString().".{$ext}";
        $this->file_name = $this->record_number.".{$ext}";
        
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

    public function sumAverage() {
        $value = 0;
        if(!empty($this->applicantGrades)){
            $query      = ApplicantGrade::find()->where(['applicant_id'=>$this->id]);
            $totalGrade = $query->asArray()->sum('grade');
            $totalData  = $query->asArray()->count();
            $value      = ($totalGrade/$totalData);
        }
        return Yii::$app->formatter->asDecimal(round($value,2,PHP_ROUND_HALF_UP));
    }

    public function getFinalStatus(){

        $applicantStanding  = ApplicantStanding::find()->where(['applicant_id'=>$this->id])->one();
        $finalStatus = $applicantStanding->final_status;

        return $finalStatus;
    }
    public function getDateFinal(){


        $dateFinal = strtotime('01'.'-'.'01'.'-'.'1900'.' 00:00:01');

        if(!empty($this->applicantStandings)){
            $applicantStanding  = ApplicantStanding::find()->where(['applicant_id'=>$this->id])->one();
            $dateFinal = $applicantStanding->date_final;
        }

        return $dateFinal;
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

    public static function getArrayGenderStatus()
    {
        return [
            //MASTER
            self::GENDER_STATUS_MALE       => 'Laki-laki',
            self::GENDER_STATUS_FEMALE     => 'Perempuan',
        ];
    }

    public static function getOneGenderStatus($_module = null)
    {
        if($_module)
        {
            $arrayModule = self::getArrayGenderStatus();
            $returnValue = 'NULL';

            switch ($_module) {
                case ($_module == self::GENDER_STATUS_MALE):
                    $returnValue = '<span class="label label-primary">'.$arrayModule[$_module].'</span>';
                    break;
                case ($_module == self::GENDER_STATUS_FEMALE):
                    $returnValue = '<span class="label label-info">'.$arrayModule[$_module].'</span>';
                    break;
                default:
                    $returnValue = '<span class="label label-default">'.$arrayModule[$_module].'</span>';
            }

            return $returnValue;

        }
        else
            return;
    }

    public static function getArrayBloodType()
    {
        return [
            self::BLOOD_TYPE_A      => 'A',
            self::BLOOD_TYPE_B      => 'B',
            self::BLOOD_TYPE_AB     => 'AB',
            self::BLOOD_TYPE_O      => 'O',
        ];
    }

    public static function getOneBloodType($_module = null){
        if($_module){
            $arrayModule = self::getArrayBloodType();
            $returnValue = 'NULL';

            switch ($_module) {
                case ($_module == self::BLOOD_TYPE_A):
                    $returnValue = '<span class="label label-primary">'.$arrayModule[$_module].'</span>';
                    break;
                case ($_module == self::BLOOD_TYPE_B):
                    $returnValue = '<span class="label label-success">'.$arrayModule[$_module].'</span>';
                    break;
                case ($_module == self::BLOOD_TYPE_AB):
                    $returnValue = '<span class="label label-warning">'.$arrayModule[$_module].'</span>';
                    break;
                case ($_module == self::BLOOD_TYPE_O):
                    $returnValue = '<span class="label label-danger">'.$arrayModule[$_module].'</span>';
                    break;
                default:
                    $returnValue = '<span class="label label-default">'.$arrayModule[$_module].'</span>';
            }
            return $returnValue;
        }
        else
            return;
    }

    public static function getArrayChildStatus()
    {
        return [
            self::CHILD_STATUS_BIOLOGICAL   => 'Anak Kandung',
            self::CHILD_STATUS_STEP         => 'Anak Tiri',
            self::CHILD_STATUS_ADOPTED      => 'Anak Angkat',
        ];
    }

    public static function getOneChildStatus($_module = null){
        if($_module){
            $arrayModule = self::getArrayChildStatus();
            $returnValue = 'NULL';

            switch ($_module) {
                case ($_module == self::CHILD_STATUS_BIOLOGICAL):
                    $returnValue = '<span class="label label-primary">'.$arrayModule[$_module].'</span>';
                    break;
                case ($_module == self::CHILD_STATUS_STEP):
                    $returnValue = '<span class="label label-info">'.$arrayModule[$_module].'</span>';
                    break;
                case ($_module == self::CHILD_STATUS_ADOPTED):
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

    public static function getArrayFinalStatus()
    {
        return [
            //MASTER
            self::FINAL_STATUS_NO       => 'Belum',
            self::FINAL_STATUS_YES      => 'Sudah',
        ];
    }

    public static function getOneFinalStatus($_module = null)
    {
        if($_module)
        {
            $arrayModule = self::getArrayFinalStatus();
            $returnValue = 'NULL';

            switch ($_module) {
                case ($_module == self::FINAL_STATUS_NO): //1
                    $returnValue = '<span class="label label-danger">'.$arrayModule[$_module].'</span>';
                    break;
                case ($_module == self::FINAL_STATUS_YES): //2
                    $returnValue = '<span class="label label-success">'.$arrayModule[$_module].'</span>';
                    break;
                default:
                    $returnValue = '<span class="label label-default">NA</span>';
            }

            return $returnValue;

        }
        else
            return;
    }

    public static function getArrayApprovalStatus()
    {
        return [
            //MASTER
            self::APPROVAL_STATUS_UNCONFIRM     => 'Antrian',
            self::APPROVAL_STATUS_REJECT        => 'Ditolak',
            self::APPROVAL_STATUS_APPROVE       => 'Disetujui',
        ];
    }

    public static function getOneApprovalStatus($_module = null)
    {
        if($_module)
        {
            $arrayModule = self::getArrayApprovalStatus();
            $returnValue = 'NULL';
            
            switch ($_module) {
                case ($_module == self::APPROVAL_STATUS_UNCONFIRM)://1
                    $returnValue = '<span class="label label-warning">'.$arrayModule[$_module].'</span>';
                    break;
                case ($_module == self::APPROVAL_STATUS_APPROVE)://2
                    $returnValue = '<span class="label label-success">'.$arrayModule[$_module].'</span>';
                    break;
                case ($_module == self::APPROVAL_STATUS_REJECT): //3
                    $returnValue = '<span class="label label-danger">'.$arrayModule[$_module].'</span>';
                    break;
                default:
                    $returnValue = '<span class="label label-default">NA</span>';
            }

            return $returnValue;
        }
        else
            return;
    }

    public static function getArrayCitizenshipStatus()
    {
        return [
            //MASTER
            self::CITIZENSHIP_STATUS_WNI    => 'Indonesia',
            self::CITIZENSHIP_STATUS_WNA    => 'Asing',
        ];
    }

    public static function getOneCitizenshipStatus($_module = null)
    {
        if($_module)
        {
            $arrayModule = self::getArrayCitizenshipStatus();
            $returnValue = 'NULL';

            switch ($_module) {
                case ($_module == self::CITIZENSHIP_STATUS_WNI):
                    $returnValue = '<span class="label label-primary">'.$arrayModule[$_module].'</span>';
                    break;
                case ($_module == self::CITIZENSHIP_STATUS_WNA):
                    $returnValue = '<span class="label label-warning">'.$arrayModule[$_module].'</span>';
                    break;
                default:
                    $returnValue = '<span class="label label-default">'.$arrayModule[$_module].'</span>';
            }

            return $returnValue;

        }
        else
            return;
    }    
    
    
    
    public static function countDaily($_dateFirst,$_dateLast){

        //$dateFirst      = strtotime($yearMonth.'-'.$day.' 00:00:01');
        //$dateLast       = strtotime($yearMonth.'-'.$day.' 23:59:59');

        $query = Applicant::find()
            ->where(['between', 'created_at',  $_dateFirst, $_dateLast]);

        $queryCount = $query->asArray()->count();
        return (!empty($queryCount)) ? $queryCount: 0 ;
    }

    public static function countFinal($_dateFirst,$_dateLast){

        //$dateFirst      = strtotime($yearMonth.'-'.$day.' 00:00:01');
        //$dateLast       = strtotime($yearMonth.'-'.$day.' 23:59:59');

        $query = Applicant::find()
            ->where(['between', 'date_final',  $_dateFirst, $_dateLast])
            ->andWhere(['final_status'=>self::FINAL_STATUS_YES]);

        $queryCount = $query->asArray()->count();
        return (!empty($queryCount)) ? $queryCount: 0 ;
    }

    public static function countGender($_genderStatus, $_eventId){

        $query = Applicant::find()
            ->where(['gender_status'=>$_genderStatus])
            ->andWhere(['final_status'=>self::FINAL_STATUS_YES])
            ->andWhere(['event_id'=>$_eventId]);

        $queryCount = $query->asArray()->count();
        return (!empty($queryCount)) ? $queryCount: 0 ;
    }

    public static function countChildStatus($_childStatus){

        $query = Applicant::find()
            ->where(['child_status'=>$_childStatus])
            ->andWhere(['final_status'=>self::FINAL_STATUS_YES]);

        $queryCount = $query->asArray()->count();
        return (!empty($queryCount)) ? $queryCount: 0 ;
    }
    
    public static function countApprovalStatus($_approvalStatus){

        $query = Applicant::find()
            ->where(['approval_status'=>$_approvalStatus])
            ->andWhere(['final_status'=>self::FINAL_STATUS_YES]);
        
        $queryCount = $query->asArray()->count();
        return (!empty($queryCount)) ? $queryCount: 0 ;
    }    

    public static function countByEvent($_eventId){

        $query = Applicant::find()
            ->where(['approval_status'=>$_approvalStatus])
            ->andWhere(['final_status'=>self::FINAL_STATUS_YES])
            ->andWhere(['tx_event.id'=>$_eventId]);
        $query->joinWith(['event']);
        
        $queryCount = $query->asArray()->count();
        return (!empty($queryCount)) ? $queryCount: 0 ;
    } 
}
