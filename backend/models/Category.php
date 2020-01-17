<?php

namespace backend\models;

use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

use \backend\models\base\Category as BaseCategory;
use backend\models\Blog as Blog;

/**
 * This is the model class for table "tx_category".
 */
class Category extends BaseCategory
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['sequence', 'time_line', 'create_time', 'update_time', 'create_by', 'update_by', 'verlock'], 'integer'],
            [['description'], 'string'],
            [['title'], 'string', 'max' => 100],
            [['label'], 'string', 'max' => 20],
            [['title'], 'unique'],
            [['verlock'], 'default', 'value' => '0'],
            [['verlock'], 'mootensai\components\OptimisticLockValidator']      
        ];         
        
    }
	
    public function beforeSave($insert) {
        if (!parent::beforeSave($insert)) {
            return false;
        }

        if (empty($this->time_line)){
            $this->time_line = Lookup::getId(Yii::$app->params['LookupToken_NO']);
        }
        
        if ($this->time_line==Lookup::getId(Yii::$app->params['LookupToken_YES'])) {
            $categories = Category::find()->where(['<>','id',$this->id])->all();
            $lookupNo = Lookup::getId(Yii::$app->params['LookupToken_NO']);
            foreach ($categories as $categoryModel) {
                $categoryModel->time_line = $lookupNo;
                $categoryModel->save();
            }
        }        

        return true;
    }    
    
    public function countAuthorBlog($author){
        return Blog::find()->where(['category_id'=>$this->id,'author_id'=>$author])->count();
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
