
<?php
use yii\helpers\Html;
use kartik\widgets\ActiveForm;
use kartik\builder\Form;
use kartik\widgets\Select2;
?>


<?php $form = ActiveForm::begin(['type' => ActiveForm::TYPE_HORIZONTAL]); ?>
<div class="row">
    <div class="col-md-8 col-xs-6 pull-left">
        <?php
            echo Form::widget([

                'model' => $model,
                'form' => $form,
                'columns' => 1,
                'attributes' => [
                    'id' => [
                        'label'=>'Kegiatan',
                        'type' => Form::INPUT_WIDGET, 
                        'widgetClass'=> Select2::className(),
                        'options' => [
                            'data' => $eventList,
                            'options' => ['placeholder' => 'Choose option', 'disabled'=>false],
                        ],                            
                        'pluginOptions' => [
                            'allowClear' => true
                        ],                            
                    ], 
                ]

            ]);
        ?>
    </div>
    <div class="col-md-4 col-xs-6 pull-right">
        <?= Html::submitButton('Submit', ['class' => 'btn btn-primary']) ?>
    </div>
</div>

<?php ActiveForm::end(); ?>

        
