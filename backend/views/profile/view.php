<?php

use kartik\detail\DetailView;
use kartik\widgets\FileInput;
/**
 * @var yii\web\View $this
 * @var backend\models\Profile $model
 */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Profiles', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="profile-view">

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
            [
                'attribute' => 'image',
                'value' => ($model->getImageUrl()),
                'format' => ['image',['width'=>'150','height'=>'150px']],

                'type'=>DetailView::INPUT_WIDGET, 
                'widgetOptions'=>[
                    'class'=> FileInput::classname(),
                ]           
            ],           
            [
                'attribute'=>'user_id', 
                'value'=>$model->user->username,
                'type'=>DetailView::INPUT_HIDDEN, 
                'options' => ['id' => 'id', 'prompt' => ''],
                'items' => $dataList,
                'widgetOptions'=>[
                    'data'=>$dataList,
                ]                
            ],             
            'name',
            'public_email:email',
            'gravatar_email:email',
            'location',
            'website',
            [
                'attribute'=>'file_name',
                'type'=>DetailView::INPUT_HIDDEN,
            ],             
            [
                'attribute'=>'bio', 
                'type'=>DetailView::INPUT_TEXTAREA,                    
            ],                
        ],
        'deleteOptions' => [
            'url' => ['delete', 'id' => $model->user_id],
        ],
        'enableEditMode' => Yii::$app->user->can('update-profile'),
    ]) ?>

    
    <div class="panel panel-info">
        <div class="panel-heading">
            <div class="panel-title">
                Role Base Access Control        
            </div>
        </div>
        <div class="panel-body">
            <table class="table table-hover">

                <tr>
                    <td class="active"><strong>Role Assigned</strong></td>
                    <td class="info">

                        <?php
                            foreach ($authAssignments as $authAssignmentModel) {
                        ?>
                            <span class="label label-primary pull-left" style="margin-right: 5px"><?php echo $authAssignmentModel->item_name; ?></span>
                        <?php
                            }
                        ?>                               

                    </td>
                </tr>         
                
                <?php if(Yii::$app->user->identity->isAdmin==true){ ?>
                    <tr>
                        <td class="active"><strong>Permission Allowed</strong></td>
                        <td class="info">

                            <?php
                                foreach ($authAssignments as $authAssignmentModel) {
                                    $authItemChilds = $authAssignmentModel->getAuthItemChild();
                                    foreach ($authItemChilds as $authItemChildModel) {
                            ?>
                                        <span class="label label-default pull-left" style="margin-right: 5px;margin-bottom: 5px">
                                            <?= $authItemChildModel->child; ?>
                                        </span>
                            <?php
                                    }
                                }
                            ?>                               

                        </td>
                    </tr>   
                <?php } ?>
            </table>
        </div>
    </div>
    
</div>

