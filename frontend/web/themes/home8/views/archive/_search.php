<?php

use kartik\widgets\ActiveForm;

/**
 * @var yii\web\View $this
 * @var backend\models\ArchiveSearch $model
 * @var yii\widgets\ActiveForm $form
 */
?>

<div class="archive-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get'
        
    ]); ?>

    <?= $form->field($model, 'title')->label(false)->textInput(['placeholder' => 'Search Title']) ?>

    <?php ActiveForm::end(); ?>

</div>
