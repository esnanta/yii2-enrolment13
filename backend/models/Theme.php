<?php

namespace backend\models;

use Yii;
use \backend\models\base\Theme as BaseTheme;

/**
 * This is the model class for table "tx_theme".
 */
class Theme extends BaseTheme
{
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return array_replace_recursive(parent::rules(),
	    [
            [['description'], 'string'],
            [['create_time', 'update_time', 'create_by', 'update_by', 'verlock'], 'integer'],
            [['title'], 'string', 'max' => 100],
            [['title'], 'unique'],
            [['verlock'], 'default', 'value' => '0'],
            [['verlock'], 'mootensai\components\OptimisticLockValidator']
        ]);
    }

    public static function getIdByTitle($title){
        $model = Theme::find()->where(['title'=>$title])->one();
        return $model->id;
    }

    // public function behaviors() {
    //     return [
    //         [
    //             'class' => BlameableBehavior::className(),
    //             'createdByAttribute' => 'create_by',
    //             'updatedByAttribute' => 'update_by',
    //         ],
    //         'timestamp' => [
    //             'class' => TimestampBehavior::className(),
    //             'attributes' => [
    //                 ActiveRecord::EVENT_BEFORE_INSERT => ['create_time', 'update_time'],
    //                 ActiveRecord::EVENT_BEFORE_UPDATE => ['update_time'],
    //             ],
    //         ],
    //     ];
    // }     
	
}
