<?php

use yii\helpers\Html;

use kartik\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\models\AccountPayable */
/* @var $form yii\widgets\ActiveForm */

?>


<div class="applicant-grade-form">

    <div class="tag-box tag-box-v3">
        <div class="row">
            <div class="col-xs-12">
                <i class="fa fa-info-circle"></i> Mohon diisi sesuai dengan dokumen yang sah/berlaku.<br>
                <i class="fa fa-info-circle"></i> Gunakan tanda baca <span class="text-danger label label-danger">TITIK</span> sebagai pemisah bilangan desimal.<br>
                <i class="fa fa-info-circle"></i> Bagi siswa dari Madrasah, nilai Pendidikan Agama ditambahkan dan dibagi sejumlah pelajaran agama.<br>
            </div>
        </div>
    </div>
    
    <?php $form = ActiveForm::begin([
        'type' => ActiveForm::TYPE_VERTICAL,
        'enableAjaxValidation' => true,
        ]); 
    ?>

    <?php
    $forms = [
        [
            'label' => '<i class="glyphicon glyphicon-book"></i> ' . Html::encode('Grade'),
            'content' => $this->render('_form_grade', [
                'row' => \yii\helpers\ArrayHelper::toArray($models->all()),
            ]),
        ],
    ];
    
    echo kartik\tabs\TabsX::widget([
        'items' => $forms,
        'position' => kartik\tabs\TabsX::POS_ABOVE,
        'encodeLabels' => false,
        'pluginOptions' => [
            'bordered' => true,
            'sideways' => true,
            'enableCache' => false,
        ],
    ]);
    ?>    
    
    <div class="form-group  pull pull-right">
        <?= Html::submitButton('Save', ['class' => 'btn btn-primary','style'=>'margin-right:5px']) ?>
        <?= Html::a(Yii::t('app', 'Cancel'), Yii::$app->request->referrer , ['class'=> 'btn btn-warning pull pull-right']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>

<?php
//    $this->registerJsFile(
//        '@web/js/applicant-grade.js',
//        ['depends' => [yii\web\JqueryAsset::className()]]
//    );
?>