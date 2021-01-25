<?php

namespace backend\models\base;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\behaviors\BlameableBehavior;

/**
 * This is the base model class for table "tx_lookup".
 *
 * @property integer $id
 * @property string $title
 * @property string $token
 * @property string $category
 * @property integer $sequence
 * @property integer $editable
 * @property string $description
 * @property integer $created_at
 * @property integer $updated_at
 * @property integer $created_by
 * @property integer $updated_by
 * @property string $verlock
 *
 * @property \backend\models\Album[] $albums
 * @property \backend\models\Applicant[] $applicants
 * @property \backend\models\ApplicantAcademic[] $applicantAcademics
 * @property \backend\models\ApplicantAlmamater[] $applicantAlmamaters
 * @property \backend\models\ApplicantDocument[] $applicantDocuments
 * @property \backend\models\ApplicantFamily[] $applicantFamilies
 * @property \backend\models\ApplicantStanding[] $applicantStandings
 * @property \backend\models\Blog[] $blogs
 * @property \backend\models\Category[] $categories
 * @property \backend\models\Comment[] $comments
 * @property \backend\models\Customer[] $customers
 * @property \backend\models\PricingDetail[] $pricingDetails
 * @property \backend\models\Staff[] $staff
 * @property \backend\models\Subscriber[] $subscribers
 */
class Lookup extends \yii\db\ActiveRecord
{
    use \mootensai\relation\RelationTrait;


    /**
    * This function helps \mootensai\relation\RelationTrait runs faster
    * @return array relation names of this model
    */
    public function relationNames()
    {
        return [
            'albums',
            'applicants',
            'applicantAcademics',
            'applicantAlmamaters',
            'applicantDocuments',
            'applicantFamilies',
            'applicantStandings',
            'blogs',
            'categories',
            'comments',
            'customers',
            'pricingDetails',
            'staff',
            'subscribers'
        ];
    }

    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['sequence', 'created_at', 'updated_at', 'created_by', 'updated_by', 'verlock'], 'integer'],
            [['description'], 'string'],
            [['title'], 'string', 'max' => 50],
            [['token'], 'string', 'max' => 5],
            [['category'], 'string', 'max' => 30],
            [['editable'], 'string', 'max' => 4],
            [['token'], 'unique'],
            [['verlock'], 'default', 'value' => '0'],
            [['verlock'], 'mootensai\components\OptimisticLockValidator']
        ];
    }

    /**
     * @inheritdoc
     */
    public static function tableName()
    {
        return 'tx_lookup';
    }

    /**
     *
     * @return string
     * overwrite function optimisticLock
     * return string name of field are used to stored optimistic lock
     *
     */
    public function optimisticLock() {
        return 'verlock';
    }

    /**
     * @inheritdoc
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'title' => 'Title',
            'token' => 'Token',
            'category' => 'Category',
            'sequence' => 'Sequence',
            'editable' => 'Editable',
            'description' => 'Description',
            'created_at' => 'Create Time',
            'updated_at' => 'Update Time',
            'created_by' => 'Create By',
            'updated_by' => 'Update By',
            'verlock' => 'Verlock',
        ];
    }
    
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getAlbums()
    {
        return $this->hasMany(\backend\models\Album::className(), ['album_type' => 'id']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getApplicants()
    {
        return $this->hasMany(\backend\models\Applicant::className(), ['gender_status' => 'id']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getApplicantAcademics()
    {
        return $this->hasMany(\backend\models\ApplicantAcademic::className(), ['tuition_payer_status' => 'id']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getApplicantAlmamaters()
    {
        return $this->hasMany(\backend\models\ApplicantAlmamater::className(), ['school_status' => 'id']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getApplicantDocuments()
    {
        return $this->hasMany(\backend\models\ApplicantDocument::className(), ['document_status' => 'id']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getApplicantFamilies()
    {
        return $this->hasMany(\backend\models\ApplicantFamily::className(), ['family_type' => 'id']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getApplicantStandings()
    {
        return $this->hasMany(\backend\models\ApplicantStanding::className(), ['final_status' => 'id']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getBlogs()
    {
        return $this->hasMany(\backend\models\Blog::className(), ['publish_status' => 'id']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCategories()
    {
        return $this->hasMany(\backend\models\Category::className(), ['time_line' => 'id']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getComments()
    {
        return $this->hasMany(\backend\models\Comment::className(), ['publish_status' => 'id']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getCustomers()
    {
        return $this->hasMany(\backend\models\Customer::className(), ['gender_status' => 'id']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getPricingDetails()
    {
        return $this->hasMany(\backend\models\PricingDetail::className(), ['available_status' => 'id']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getStaff()
    {
        return $this->hasMany(\backend\models\Staff::className(), ['gender_lookup' => 'id']);
    }
        
    /**
     * @return \yii\db\ActiveQuery
     */
    public function getSubscribers()
    {
        return $this->hasMany(\backend\models\Subscriber::className(), ['active_status' => 'id']);
    }
    
    /**
     * @inheritdoc
     * @return array mixed
     */
    public function behaviors()
    {
        return [
            'timestamp' => [
                'class' => TimestampBehavior::className(),
                'createdAtAttribute' => 'created_at',
                'updatedAtAttribute' => 'updated_at',
            ],
            'blameable' => [
                'class' => BlameableBehavior::className(),
                'createdByAttribute' => 'created_by',
                'updatedByAttribute' => 'updated_by',
            ],
        ];
    }
}
