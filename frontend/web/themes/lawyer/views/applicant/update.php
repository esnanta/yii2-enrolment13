<?php

use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\Applicant $model
 */

$this->title = 'Update Applicant: ' . ' ' . $model->title;
//$this->params['breadcrumbs'][] = ['label' => 'Applicants', 'url' => ['index']];
//$this->params['breadcrumbs'][] = ['label' => $model->title, 'url' => ['view', 'id' => $model->id]];
//$this->params['breadcrumbs'][] = 'Update';
?>

<!-- Default Outline Panel-->
<div class="card rounded-0">
  <h3 class="card-header h5 rounded-0">
    <i class="fa fa-tasks g-font-size-default g-mr-5"></i>
    Upload Foto 3x4
  </h3>

            <?= $this->render('_form_picture', [
                'model' => $model,
            ]) ?>

</div>
<!-- End Default Outline Panel-->

