<?php
namespace common\models;

use Yii;
use yii\base\Model;

/**
 * Login form
 */
class ReportApplicant extends Model
{
    public $data_first;
    public $data_last;

    public $gender_status;
    public $final_status;
    public $approval_status;
    
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            // username and password are both required
            [['option', 'data_first', 'data_last'], 'required'],
            [['gender_status','final_status','approval_status'], 'safe'],
        ];
    }
    
    public function attributeLabels()
    {
        return [
            'data_first' => 'Data First',
            'data_last' => 'Data Last',
            
            'gender_status' => 'Jenis Kelamin',
            'final_status' => 'Final',
            'approval_status' => 'Approval',            
        ];
    }
}
