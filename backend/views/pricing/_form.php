<?php

use kartik\widgets\ActiveForm;
use kartik\widgets\Select2;
use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model \common\models\Pricing */
/* @var $form yii\widgets\ActiveForm */

\mootensai\components\JsBlock::widget(['viewFile' => '_script', 'pos'=> \yii\web\View::POS_END, 
    'viewParams' => [
        'class' => 'PricingDetail', 
        'relID' => 'pricing-detail', 
        'value' => \yii\helpers\Json::encode($model->pricingDetails),
        'isNewRecord' => ($model->isNewRecord) ? 1 : 0
    ]
]);
?>

<div class="pricing-form">

    <?php $form = ActiveForm::begin([
        'type' => ActiveForm::TYPE_HORIZONTAL,
        'enableAjaxValidation' => FALSE,
        ]); 
    ?>

    <?= $form->errorSummary($model); ?>

    
    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'title')->textInput(['maxlength' => true, 'placeholder' => 'Title']) ?>
            <?= $form->field($model, 'quantity')->textInput(['maxlength' => true, 'placeholder' => 'Quantity']) ?>
        </div>    
        <div class="col-md-6">

            <?= $form->field($model, 'product_id')->widget(Select2::classname(), [
                'data' => $productList,
                'options' => ['placeholder' => 'Choose Product', 'disabled'=>true],
                'pluginOptions' => [
                    'allowClear' => true
                ],
            ]); ?>    
            <?= $form->field($model, 'measure_id')->widget(Select2::classname(), [
                'data' => $measureList,
                'options' => ['placeholder' => 'Choose Measure'],
                'pluginOptions' => [
                    'allowClear' => true
                ],
            ]); ?>            
        </div>    
    </div>
    
    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'price')->textInput(['maxlength' => true, 'placeholder' => 'Price']) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field($model, 'sequence')->textInput(['maxlength' => true, 'placeholder' => 'Sequence']) ?>
        </div>        
    </div>


    <div class="row">
        <div class="col-md-12">
            <?php
            $forms = [
                [
                    'label' => '<i class="glyphicon glyphicon-book"></i> ' . Html::encode('PricingDetail'),
                    'content' => $this->render('_formPricingDetail', [
                        'row' => \yii\helpers\ArrayHelper::toArray($pricingDetails),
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
        </div>
    </div>    
    

    
    <div class="row">
        <div class="col-md-6">
            <?= $form->field($model, 'description')->textarea(['rows' => 6]) ?>
        </div>
    </div>    
    
    <?= Html::submitButton($model->isNewRecord ? 'Create' : 'Update', ['class' => $model->isNewRecord ? 'btn btn-success' : 'btn btn-primary']) ?>
    <?= Html::a(Yii::t('app', 'Cancel'), Yii::$app->request->referrer , ['class'=> 'btn btn-danger']) ?>  

    <?php ActiveForm::end(); ?>

</div>

<?php
    $this->registerJsFile(
        '@web/js/pricing.js',
        ['depends' => [yii\web\JqueryAsset::className()]]
    );
?>