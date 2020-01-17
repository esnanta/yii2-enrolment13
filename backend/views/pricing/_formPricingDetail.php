<div class="form-group" id="add-pricing-detail">
<?php
use kartik\grid\GridView;
use kartik\builder\TabularForm;
use yii\data\ArrayDataProvider;
use yii\helpers\Html;
use yii\widgets\Pjax;

$dataProvider = new ArrayDataProvider([
    'allModels' => $row,
    'pagination' => [
        'pageSize' => -1
    ]
]);
echo TabularForm::widget([
    'dataProvider' => $dataProvider,
    'formName' => 'PricingDetail',
    'checkboxColumn' => false,
    'actionColumn' => false,
    'attributeDefaults' => [
        'type' => TabularForm::INPUT_TEXT,
    ],
    'attributes' => [

        "id" => ['type' => TabularForm::INPUT_HIDDEN, 'columnOptions' => ['hidden'=>true]],
        
        'dummy_feature_id' => [
            'label' => Yii::$app->params['Attribute_Feature'],
            'type' => TabularForm::INPUT_WIDGET,
            'widgetClass' => \kartik\widgets\Select2::className(),
            'options' => [
                'data' => \yii\helpers\ArrayHelper::map(\backend\models\Feature::find()->orderBy('title')->asArray()->all(), 'id', 'title'),
                'options' => ['placeholder' => 'Choose Feature','disabled'=>true],
            ],
        ],
        
        'dummy_sequence' => [
            'label' => Yii::$app->params['Attribute_Sequence'],
            'type' => TabularForm::INPUT_TEXT,
            'options' => ['disabled'=>true],           
        ],
        
        'dummy_description' => [
            'label' => Yii::$app->params['Attribute_Description'],
            'type' => TabularForm::INPUT_TEXT,
            'options' => ['disabled'=>true],         
        ],        
        
        
        'feature_id' => [
            'label' => '',
            'type' => TabularForm::INPUT_HIDDEN,
            'widgetClass' => \kartik\widgets\Select2::className(),
            'options' => [
                'data' => \yii\helpers\ArrayHelper::map(\backend\models\Feature::find()->orderBy('title')->asArray()->all(), 'id', 'title'),
                'options' => ['placeholder' => 'Choose Feature'],
            ],
            'columnOptions' => ['hidden'=>true]
        ],
        
        'sequence' => ['label' => '','type' => TabularForm::INPUT_HIDDEN,'columnOptions' => ['hidden'=>true]],
        
        'description' => ['label' => '','type' => TabularForm::INPUT_HIDDEN,'columnOptions' => ['hidden'=>true]],
//
//        'del' => [
//            'type' => 'raw',
//            'label' => '',
//            'value' => function($model, $key) {
//                return
//                    Html::hiddenInput('Children[' . $key . '][id]', (!empty($model['id'])) ? $model['id'] : "") .
//                    Html::a('<i class="glyphicon glyphicon-trash"></i>', '#', ['title' =>  'Delete', 'onClick' => 'delRowPricingDetail(' . $key . '); return false;', 'id' => 'pricing-detail-del-btn']);
//            },
//        ],
    ],
    'gridSettings' => [
        'panel' => [
            'heading' => false,
            'type' => GridView::TYPE_DEFAULT,
            'before' => false,
            'footer' => false,
            //'after' => Html::button('<i class="glyphicon glyphicon-plus"></i>' . 'Add Detail', ['type' => 'button', 'class' => 'btn btn-success kv-batch-create', 'onClick' => 'addRowPricingDetail()']),
        ]
    ]
]);
echo  "    </div>\n\n";
?>

