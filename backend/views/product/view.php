<?php

use kartik\detail\DetailView;
use kartik\select2\Select2;
use bajadev\ckeditor\CKEditor;
use yii\helpers\Html;
/**
 * @var yii\web\View $this
 * @var backend\models\Product $model
 */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Products', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

$update = Html::a('<i class="glyphicon glyphicon-pencil"></i>', ['update', 'id' => $model->id], ['class' => 'pull-right detail-button','style'=>'padding:0 5px']);

?>
<div class="product-view">
    <div class="nav-tabs-custom">
        <ul class="nav nav-tabs">
            <li class="active"><a href="#tab_1" data-toggle="tab">Product <?= (!empty($model->title)) ? '<span class="label label-primary">'.$model->title.'</span>':'NA?';?></a></li>       
            <li>
                <a href="#tab_2" data-toggle="tab">
                    Features <?= '<span class="label label-primary">'.$providerProductFeature->totalCount.'<span>';?>
                </a>
            </li>             
            <li>
                <a href="#tab_3" data-toggle="tab">
                    Images <?= '<span class="label label-primary">'.$providerProductImage->totalCount.'<span>';?>
                </a>
            </li>              
            <li class="btn-group pull-right">
                <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">
                  Shortcuts <span class="caret"></span>
                </button>                
                <ul class="dropdown-menu">
                    
                    <li role="presentation">
                        <?=
                            Html::a(
                                    '<span class=""><i class="fa fa-plus"></i> Product Feature</span>', 
                                    Yii::$app->getUrlManager()->createUrl([
                                        'product-feature/create', 
                                        'id' => $model->id, 
                                        'title' => $model->title]),
                                    [
                                        'role'=>'menuitem',
                                        'tabindex'=>'-1',
                                    ]
                            );
                        ?>                        
                    </li>  
                    
                    <li role="presentation">
                        <?=
                            Html::a(
                                    '<span class=""><i class="fa fa-plus"></i> Product Image</span>', 
                                    Yii::$app->getUrlManager()->createUrl([
                                        'product-image/create', 
                                        'id' => $model->id, 
                                        'title' => $model->title]),
                                    [
                                        'role'=>'menuitem',
                                        'tabindex'=>'-1',
                                    ]
                            );
                        ?>                        
                    </li>                          
                </ul>
            </li> 
        </ul>
        
        <!-- /////////////////////////////////////////////////////////// -->
        <!-- /////////////////////////////////////////////////////////// -->
        <!-- /////////////////////////////////////////////////////////// -->        
        
        <div class="tab-content">
            <div class="tab-pane active" id="tab_1">
                <?= DetailView::widget([
                    'model' => $model,
                    'condensed' => false,
                    'hover' => true,
                    'mode' => Yii::$app->request->get('edit') == 't' ? DetailView::MODE_EDIT : DetailView::MODE_VIEW,
                    'panel' => [
                        'heading' => $this->title.$update,
                        'type' => DetailView::TYPE_INFO,
                    ],
                    'attributes' => [
                        [
                            'columns' => [

                                [
                                    'attribute' => 'title',
                                    'type'=>DetailView::INPUT_TEXT, 
                                    'valueColOptions'=>['style'=>'width:30%']
                                ],                     
                                [
                                    'attribute'=>'product_type_id', 
                                    'value'=>($model->product_type_id!=null) ? $model->productType->title:'',
                                    'type'=>DetailView::INPUT_SELECT2, 
                                    'options' => ['id' => 'product_type_id', 'prompt' => '', 'disabled'=>false],
                                    'items' => $productTypeList,
                                    'widgetOptions'=>[
                                        'class'=> Select2::className(),
                                        'data'=>$productTypeList,
                                    ],
                                    'valueColOptions'=>['style'=>'width:30%']
                                ],
                            ],
                        ],                         
                                            
                        [
                            'group'=>true,
                            'rowOptions'=>['class'=>'default']
                        ],              
                        [
                            'attribute' => 'cover',
                            'format' => ['image',['width'=>'150','height'=>'100']],
                            'type'=>DetailView::INPUT_HIDDEN,          
                        ],                                    
            
                        'description:ntext',        

                        [
                            'group'=>true,
                            'rowOptions'=>['class'=>'default']
                        ],              

                        [
                            'attribute'=>'content', 
                            'format'=>'html',
                            'value'=>$model->content,
                            'type'=>DetailView::INPUT_WIDGET, 
                            'widgetOptions'=>[
                                'class'=> CKEditor::className(),
                                'editorOptions' => [
                                    'preset' => 'full', // basic, standard, full
                                    'inline' => false,
                                    'filebrowserBrowseUrl' => 'browse-images',
                                    'filebrowserUploadUrl' => 'upload-images',
                                    'extraPlugins' => 'imageuploader',
                                ],                      
                            ],              
                        ], 
                        [
                            'group'=>true,
                            'rowOptions'=>['class'=>'default']
                        ],                        
                        [
                            'columns' => [
                                [
                                    'attribute'=>'created_at', 
                                    'format'=>'date',
                                    'type'=>DetailView::INPUT_HIDDEN,      
                                    'valueColOptions'=>['style'=>'width:30%']
                                ],  
                                [
                                    'attribute'=>'updated_at', 
                                    'format'=>'date',
                                    'type'=>DetailView::INPUT_HIDDEN, 
                                    'valueColOptions'=>['style'=>'width:30%']
                                ],                                
                            ],
                        ],
                        [
                            'columns' => [
                                [
                                    'attribute'=>'created_by',
                                    'value'=>($model->created_by!=null) ? \backend\models\User::getName($model->created_by):'',
                                    'type'=>DetailView::INPUT_HIDDEN,
                                    'valueColOptions'=>['style'=>'width:30%']
                                ],
                                [
                                    'attribute'=>'updated_by',
                                    'value'=>($model->updated_by!=null) ? \backend\models\User::getName($model->updated_by):'',
                                    'type'=>DetailView::INPUT_HIDDEN,
                                    'valueColOptions'=>['style'=>'width:30%']
                                ],                                
                            ],
                        ],   
                    ],
                    'deleteOptions' => [
                        'url' => ['delete', 'id' => $model->id],
                    ],
                    'enableEditMode' => FALSE,
                ]) ?>
                
                <hr>

                <div class="row">
                    <?php
                        foreach ($providerProductImage->getModels() as $i => $photoModel) {
                    ?>
                            <div class="col-sm-3 margin-bottom">

                                <div class="box box-widget">
                                    <div class="box-body">                    
                                        <div class="btn-group pull-right">
                                            <?=
                                                Html::a('<i class="fa fa-refresh"></i>', ['product-image/cover','id'=>$photoModel->id, 'title'=>$photoModel->title],
                                                        ['class'=>'btn btn-default', 'title' => 'Set As Album Cover']);
                                            ?>
                                            <?=
                                                Html::a('<i class="fa fa-eye"></i>', ['product-image/view','id'=>$photoModel->id, 'title'=>$photoModel->title],
                                                        ['class'=>'btn btn-default', 'title' => 'View Photo']);
                                            ?>
                                            <?=             
                                                Html::a('<i class="glyphicon glyphicon-trash"></i>', 
                                                    ['product-image/delete','id'=>$photoModel->id],
                                                    [
                                                        'class'=>'btn btn-default',
                                                        'data-toggle' => 'tooltip',
                                                        'title' => 'Delete Photo',
                                                        'data' => [
                                                            'confirm' => 'Are you sure you want to delete this image?',
                                                            'method' => 'post',
                                                        ],                                                
                                                    ]
                                                );
                                            ?>                             
                                        </div>

                                        <br>

                                        <?=Html::img($photoModel->getImageUrl(), ['class'=>'img-responsive','style'=>'height:150px']);?>

                                    </div>
                                </div>                    

                            </div>        
                    <?php
                        }
                    ?>        
                </div>
                
                
            </div>
            <div class="tab-pane" id="tab_2">
                <?= 
                    $this->render('_product_feature', [
                        'providerProductFeature'=>$providerProductFeature,
                    ]);
                ?>
            </div>          
            <div class="tab-pane" id="tab_3">
                <?= 
                    $this->render('_product_image', [
                        'providerProductImage'=>$providerProductImage,
                    ]);
                ?>
            </div>             
        </div>
    </div>
    
    
            

</div>

