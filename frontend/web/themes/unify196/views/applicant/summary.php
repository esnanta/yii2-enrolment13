<?php

use yii\helpers\Html;
use kartik\detail\DetailView;
use kartik\datecontrol\DateControl;

/**
 * @var yii\web\View $this
 * @var backend\models\Applicant $model
 */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Applicants', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="applicant-view">

    <?= DetailView::widget([
        'model' => $model,
        'condensed' => false,
        'hover' => true,
        'mode' => Yii::$app->request->get('edit') == 't' ? DetailView::MODE_EDIT : DetailView::MODE_VIEW,
        'panel' => [
            'heading' => $this->title,
            'type' => DetailView::TYPE_INFO,
        ],
        'attributes' => [
            'id',
            'user_id',
            'record_number',
            'identity_number',
            'title',
            'gender_status',
            'birth_place',
            'date_birth',
            'religion_id',
            'citizenship_id',
            'address_street',
            'address_village',
            'address_sub_district',
            'address_city',
            'address_province',
            'phone_number',
            'hobby:ntext',
            'blood_type',
            'height',
            'weight',
            'illness:ntext',
            'disablility:ntext',
            'description:ntext',
            'create_time:datetime',
            'update_time:datetime',
            'create_by',
            'update_by',
            'verlock',
        ],
        'deleteOptions' => [
            'url' => ['delete', 'id' => $model->id],
        ],
        'enableEditMode' => true,
    ]) ?>

</div>
