<?php

use common\models\Applicant;
use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = Yii::t('frontend', 'Applicant');
$this->params['breadcrumbs'] = [$this->title];
$new = $applicant->isNewRecord;
?>
<?php if (!$new): ?>
    <?= $this->render('/registration/_context', $context) ?>
<?php endif; ?>
<div class="row">
    <div class="<?= $new ? 'col-12' : 'col-lg-8' ?>">
        <?php if ($editable): ?>
            <?= $this->render('_form', compact('applicant', 'users', 'events')) ?>
        <?php elseif ($new): ?>
            <p class="alert alert-info"><?= Html::encode(Yii::t('frontend', 'Registration is closed.')) ?></p>
        <?php else: ?>
            <div class="card">
                <div class="card-header">
                    <h2 class="card-title"><?= Yii::t('frontend', 'Biodata') ?></h2>
                </div>
                <div class="card-body table-responsive">
                    <?= DetailView::widget([
                        'model' => $applicant,
                        'options' => ['class' => 'table table-striped table-bordered detail-view enrolment-crud-detail'],
                        'attributes' => [
                            ['attribute' => 'record_number', 'label' => Yii::t('frontend', 'Registration number')],
                            ['attribute' => 'title', 'label' => Yii::t('frontend', 'Full name')],
                            ['label' => Yii::t('frontend', 'Date of birth'), 'value' => $applicant->date_birth ? substr($applicant->date_birth, 0, 10) : null],
                            ['attribute' => 'birth_place', 'label' => Yii::t('frontend', 'Place of birth')],
                            ['label' => Yii::t('frontend', 'Gender'), 'value' => match ((int) $applicant->gender_status) {
                                Applicant::GENDER_STATUS_MALE => Yii::t('frontend', 'Male'),
                                Applicant::GENDER_STATUS_FEMALE => Yii::t('frontend', 'Female'),
                                default => null,
                            }],
                            ['attribute' => 'phone_number', 'label' => Yii::t('frontend', 'Phone number')],
                            ['attribute' => 'address_street', 'label' => Yii::t('frontend', 'Address')],
                            ['attribute' => 'address_city', 'label' => Yii::t('frontend', 'City / regency')],
                        ],
                    ]) ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
    <?php if (!$new): ?>
        <div class="col-lg-4">
            <?= $this->render('_portrait', compact('applicant', 'hasPortrait', 'editable')) ?>
        </div>
    <?php endif; ?>
</div>
<?= Html::a(Yii::t('frontend', 'Summary'), ['/registration/index', 'id' => $applicant->id],
    ['class' => 'btn btn-secondary mb-3']) ?>
