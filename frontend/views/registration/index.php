<?php

use frontend\models\RegistrationNavigation;
use yii\helpers\Html;

$this->title = Yii::t('frontend', 'Registration') . ' · ' . Yii::t('frontend', 'Summary');
?>
<h1><?= Html::encode($this->title) ?></h1>
<?php if (!$applicant): ?>
    <p><?= Html::encode(Yii::t('frontend', 'No application for the current event.')) ?></p>
    <?php if (!$open): ?>
        <p class="alert alert-info"><?= Yii::t('frontend', 'Registration is closed.') ?></p>
    <?php endif; ?>
    <?= Html::a($open ? Yii::t('frontend', 'Start registration') : Yii::t('frontend', 'Applicant'),
        ['/applicant/index'], ['class' => 'btn btn-primary']) ?>
<?php else: ?>
    <?= $this->render('_context', $context) ?>
    <?php
    $final = $applicant->isFinalized();
    $percent = $completeness['percent'];
    $links = RegistrationNavigation::links($applicant->id);
    $sections = ['profile' => ['percent' => $profileComplete ? 100 : 0]] + $completeness['sections'];
    ?>
    <section class="card" id="registration-completeness">
        <div class="card-body">
            <div class="d-flex flex-wrap align-items-center justify-content-between mb-2">
                <h2 class="h5 mb-0"><?= Yii::t('frontend', 'Registration completeness') ?> · <?= $percent ?>%</h2>
                <span class="badge badge-<?= $final ? 'success' : 'secondary' ?>">
                    <?= $final ? Yii::t('frontend', 'Finalized') : Yii::t('frontend', 'Draft') ?>
                </span>
            </div>
            <div class="progress mb-3">
                <div class="progress-bar<?= $completeness['complete'] ? ' bg-success' : '' ?>" role="progressbar"
                     style="width: <?= $percent ?>%" aria-valuenow="<?= $percent ?>" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
            <nav class="list-group list-group-flush" aria-label="<?= Html::encode(Yii::t('frontend', 'Registration details')) ?>">
                <?php foreach ($sections as $key => $section): ?>
                    <?php $complete = $section['percent'] === 100; ?>
                    <div class="list-group-item px-0 d-flex justify-content-between align-items-center">
                        <div>
                            <?= Html::a(Html::encode($links[$key][0]), $links[$key][1]) ?>
                            <small class="text-muted d-block">
                                <?= $key === 'profile' ? Yii::t('frontend', 'Informational only')
                                    : $section['filled'] . '/' . $section['required'] ?>
                            </small>
                        </div>
                        <span class="badge badge-<?= $complete ? 'success' : 'warning' ?>">
                            <?= $complete ? Yii::t('frontend', 'Complete') : Yii::t('frontend', 'Incomplete') ?>
                        </span>
                    </div>
                <?php endforeach; ?>
            </nav>
        </div>
        <div class="card-footer">
            <?= Html::errorSummary($applicant) ?>
            <?php if ($final): ?>
                <p class="text-success"><?= Yii::t('frontend', 'Registration has been finalized.') ?></p>
                <?php if (!$completeness['complete']): ?>
                    <p class="alert alert-warning"><?= Yii::t('frontend', 'Finalized registration has incomplete data.') ?></p>
                <?php endif; ?>
                <?= Html::a(Yii::t('frontend', 'Print registration packet'), ['print-document', 'id' => $applicant->id], ['class' => 'btn btn-outline-primary']) ?>
                <?= Html::a(Yii::t('frontend', 'Print participant card'), ['print-card', 'id' => $applicant->id], ['class' => 'btn btn-outline-primary']) ?>
            <?php elseif ($editable): ?>
                <?= Html::beginForm(['finalize', 'id' => $applicant->id], 'post', ['id' => 'registration-finalize']) ?>
                <?= Html::hiddenInput('expectedVersion', (string) $applicant->verlock) ?>
                <?= Html::submitButton(Yii::t('frontend', 'Finalize'), [
                    'class' => 'btn btn-success',
                    'disabled' => !$completeness['complete'],
                    'data-confirm' => Yii::t('frontend', 'Finalize this registration? The data will become read-only.'),
                ]) ?>
                <?= Html::endForm() ?>
            <?php else: ?>
                <?= Yii::t('frontend', 'Registration for this event is closed.') ?>
            <?php endif; ?>
        </div>
    </section>
<?php endif; ?>
<?php if ($applications): ?>
    <h2 class="h5 mt-3"><?= Yii::t('frontend', 'Other registrations') ?></h2>
    <ul class="list-group">
        <?php foreach ($applications as $application): ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <?= Html::a(Html::encode($application->event?->title ?: Yii::t('frontend', 'Application')), ['view', 'id' => $application->id], ['class' => 'text-break mr-3']) ?>
                <span><?= Html::encode($application->isFinalized() ? Yii::t('frontend', 'Finalized') : Yii::t('frontend', 'Draft')) ?></span>
            </li>
        <?php endforeach; ?>
    </ul>
<?php endif; ?>
