<?php

// @generator-preserve: retains project-specific Applicant behavior.

use yii\helpers\Html;
use yii\widgets\DetailView;

/**
 * @var yii\web\View $this
 * @var common\models\ApplicantFamily $model
 */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Applicant Families'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="applicant-family-view">
    <div class="card">
        <div class="card-header d-flex flex-wrap align-items-center">
            <?php if (Yii::$app->user->can('applicantFamily.index')): ?>            <?php echo Html::a(Yii::t('yii', 'Back'), ['index'], ['class' => 'btn btn-secondary mr-2 my-1']) ?>
            <?php endif; ?>            <?php if (!$model->applicant?->isFinalized() && Yii::$app->user->can('applicantFamily.update', ['model' => $model])): ?>            <?php echo Html::a(Yii::t('backend', 'Update'), ['update', 'id' => $model->id], ['class' => 'btn btn-primary mr-2 my-1']) ?>
            <?php endif; ?>            <?php if (!$model->applicant?->isFinalized() && Yii::$app->user->can('applicantFamily.delete', ['model' => $model])): ?>            <?php echo Html::beginForm(['delete', 'id' => $model->id], 'post', ['class' => 'd-inline-flex my-1']) ?>
            <?php echo Html::hiddenInput('expectedVersion', (string) $model->verlock) ?>
            <?php echo Html::submitButton(Yii::t('backend', 'Delete'), [
                'class' => 'btn btn-danger',
                'data-confirm' => Yii::t('backend', 'Are you sure you want to delete this item?'),
            ]) ?>
            <?php echo Html::endForm() ?>
            <?php endif; ?>        </div>
        <div class="card-body">
            <?php echo DetailView::widget([
                'model' => $model,
                'options' => [
                    'class' => 'table table-striped table-bordered detail-view',
                    'style' => 'width: 100%; table-layout: fixed; white-space: normal; overflow-wrap: anywhere;',
                ],
                'attributes' => [
                    'office_id',
                    'applicant_id',
                    'event_id',
                    'family_type',
                    'title',
                    'identity_number',
                    'birth_place',
                    'date_birth',
                    'religion_id',
                    'educational_stage_id',
                    'occupation_id',
                    'income_id',
                    'phone_number',
                    'citizenship_status',
                    'address_street',
                    'address_village',
                    'address_sub_district',
                    'address_city',
                    'address_province',
                    'description:ntext',

                ],
            ]) ?>
        </div>
    </div>
</div>
