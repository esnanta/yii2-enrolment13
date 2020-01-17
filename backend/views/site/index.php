<?php
use yii\helpers\Html;
use kartik\grid\GridView;
use yii\widgets\Pjax;

$this->title = 'Dashboard';

$create = Html::a('<i class="glyphicon glyphicon-plus"></i>', ['note/create'], ['class' => 'pull-right detail-button','style'=>'padding:0 5px']);
?>

<!-- Info boxes -->
<div class="row">
    <div class="col-md-3 col-md-6">
        <!-- Profile Image -->
        <div class="box box-primary">
            <div class="box-body box-profile">
                <img src="<?= $profileImage ?>" class="profile-user-img img-responsive img-circle" style="width:100px;height:100px" alt="<?=$profileName;?>"/>

                <h3 class="profile-username text-center">
                    <?=Html::a($profileName, ['/profile/view','id'=>$profile->user_id,]);?>
                </h3>

                <p class="text-muted text-center"><?= $profile->user->email;?></p>

                <strong><i class="fa fa-user"></i> Role</strong>

                <p class="text-muted margin-bottom-15">
                    <?php
                        foreach ($authAssignments as $authAssignmentModel) {
                    ?>
                        <span class="label label-default"><?php echo $authAssignmentModel->item_name; ?></span>
                    <?php
                        }
                    ?>       
                </p>                
                
                <strong><i class="fa fa-map-marker margin-r-5"></i> Lokasi</strong>

                <p class="text-muted">
                  <?= $profile->location;?>
                </p>                
                
                <strong><i class="fa fa-book margin-r-5"></i> Bio</strong>

                <p class="text-muted">
                  <?= $profile->bio;?>
                </p>

                <?=Html::a('Update', ['/profile/view','id'=>$profile->user_id, 'edit' => 't'], ['class' => 'btn btn-primary btn-block']);?>
            </div>
            <!-- /.box-body -->
        </div>
        <!-- /.box -->             
    </div>
    
    <div class="col-md-9 col-xs-6">
        <div class="box box-primary">
            <div class="box-body box-profile">
                <?php
                    if ($providerNote->totalCount) {
                        Pjax::begin(); echo GridView::widget([
                            'dataProvider' => $providerNote,
                            'toolbar'=>[],
                            'summary'=>'',
                            'columns' => [
                                ['class' => 'yii\grid\SerialColumn'],
                                [
                                    'attribute' => 'title',
                                    'format'=>'html',
                                    'value' => function($model){
                                        if ($model->title)
                                        {return Html::a($model->title, $model->getUrl());}
                                        else
                                        {return NULL;}
                                    },
                                ],         
                                [
                                    'attribute'=>'staff_id', 
                                    'vAlign'=>'middle',
                                    'width'=>'180px',
                                    'value'=>function ($model, $key, $index, $widget) { 
                                        return ($model->staff_id!=null) ? $model->staff->title:'';
                                    },
                                    'format'=>'raw'
                                ],                                              
                                [
                                    'attribute'=>'note_type_id', 
                                    'vAlign'=>'middle',
                                    'width'=>'180px',
                                    'value'=>function ($model, $key, $index, $widget) { 
                                        return ($model->note_type_id!=null) ? $model->noteType->title:'';
                                    },
                                    'format'=>'raw'
                                ],                                        
                                [
                                    'attribute' => 'date_issued',
                                    'format'=>'date',                
                                ],                                                   
                                [
                                    'attribute' => 'date_due',
                                    'format'=>'date',                
                                ], 
                            ],
                            'responsive' => true,
                            'hover' => true,
                            'condensed' => true,
                            'floatHeader' => true,

                            'panel' => [
                                'heading' => '<h3 class="panel-title"><i class="glyphicon glyphicon-th-list"></i> '.'Note'.$create.' </h3>',
                                'type' => 'default',
                                'showFooter' => false
                            ],
                        ]); Pjax::end();     
                    }
                    else{
                        $create = Html::a('<i class="glyphicon glyphicon-plus"></i> Note Baru', ['note/create'], ['class' => 'btn btn-primary']);
                        echo $create;
                    }
                ?>
            </div>
        </div>
    </div>
</div>
<!-- /.row -->

