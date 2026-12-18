<?php

use frontend\models\RegistrationNavigation;
use rmrevin\yii\fontawesome\FAS;
use yii\helpers\Html;

$this->title = Yii::t('frontend', 'Summary');
$this->params['breadcrumbs'] = [$this->title];
?>
<?php if (!$applicant): ?>
    <div class="card">
        <div class="card-body text-center py-5">
            <?= FAS::icon('clipboard-list', ['class' => 'fa-3x text-muted mb-3']) ?>
            <h2 class="h5"><?= Yii::t('frontend', 'No application for the current event.') ?></h2>
            <?php if ($open): ?>
                <?= Html::a(FAS::icon('plus') . ' ' . Yii::t('frontend', 'Start registration'),
                    ['/applicant/index'], ['class' => 'btn btn-success mt-2']) ?>
            <?php else: ?>
                <p class="mb-0 text-muted"><?= Yii::t('frontend', 'Registration is closed.') ?></p>
            <?php endif; ?>
        </div>
    </div>
<?php else: ?>
    <?= $this->render('_context', $context) ?>
    <?php
    $final = $applicant->isFinalized();
    $percent = $completeness['percent'];
    $links = RegistrationNavigation::links($applicant->id);
    $sections = ['profile' => ['percent' => $profileComplete ? 100 : 0]] + $completeness['sections'];
    ?>
    <section id="registration-completeness">
        <div class="row">
            <div class="col-md-6 d-flex">
                <div class="info-box">
                    <span class="info-box-icon <?= $completeness['complete'] ? 'bg-success' : 'bg-info' ?>">
                        <?= FAS::icon('tasks') ?>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text"><?= Yii::t('frontend', 'Completeness') ?></span>
                        <strong class="info-box-number h4 mb-0"><?= $percent ?>%</strong>
                        <div class="progress">
                            <div class="progress-bar <?= $completeness['complete'] ? 'bg-success' : 'bg-info' ?>"
                                 role="progressbar" aria-label="<?= Yii::t('frontend', 'Completeness') ?>"
                                 style="width: <?= $percent ?>%" aria-valuenow="<?= $percent ?>"
                                 aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 d-flex">
                <div class="info-box">
                    <span class="info-box-icon <?= $final ? 'bg-success' : 'bg-secondary' ?>">
                        <?= FAS::icon($final ? 'check-circle' : 'file-alt') ?>
                    </span>
                    <div class="info-box-content">
                        <span class="info-box-text"><?= Yii::t('frontend', 'Registration status') ?></span>
                        <strong class="info-box-number h5 mb-0 <?= $final ? 'text-success' : 'text-secondary' ?>">
                            <?= $final ? Yii::t('frontend', 'Finalized') : Yii::t('frontend', 'Draft') ?>
                        </strong>
                        <small class="text-muted">
                            <?php if (!$editable): ?>
                                <?= Yii::t('frontend', 'Read-only') ?>
                            <?php elseif ($completeness['complete']): ?>
                                <?= Yii::t('frontend', 'Ready to finalize') ?>
                            <?php else: ?>
                                <?= Yii::t('frontend', 'Finalization is available even with incomplete data.') ?>
                            <?php endif; ?>
                        </small>
                    </div>
                </div>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h2 class="card-title"><?= Yii::t('frontend', 'Registration completeness') ?></h2>
            </div>
            <div class="card-body p-0 table-responsive">
                <table class="table table-striped table-bordered table-sm mb-0"
                       aria-label="<?= Html::encode(Yii::t('frontend', 'Registration details')) ?>">
                    <thead>
                        <tr>
                            <th scope="col" class="pl-3"><?= Yii::t('frontend', 'Section') ?></th>
                            <th scope="col"><?= Yii::t('frontend', 'Status') ?></th>
                            <th scope="col" class="text-right pr-3"><?= Yii::t('frontend', 'Actions') ?></th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($sections as $key => $section): ?>
                        <?php $complete = $section['percent'] === 100; ?>
                        <tr>
                            <th scope="row" class="pl-3 align-middle font-weight-normal">
                                <?= Html::encode($links[$key][0]) ?>
                                <?php if ($key === 'profile'): ?>
                                    <small class="d-block text-muted"><?= Yii::t('frontend', 'Profile does not affect finalization.') ?></small>
                                <?php else: ?>
                                    <small class="text-muted ml-1"><?= $section['filled'] ?>/<?= $section['required'] ?></small>
                                <?php endif; ?>
                            </th>
                            <td class="align-middle">
                                <span class="<?= $complete ? 'text-success' : 'text-dark' ?>">
                                    <?= FAS::icon($complete ? 'check-circle' : 'exclamation-circle',
                                        ['class' => $complete ? 'text-success' : 'text-warning']) ?>
                                    <?= $complete ? Yii::t('frontend', 'Complete') : Yii::t('frontend', 'Incomplete') ?>
                                </span>
                            </td>
                            <td class="align-middle text-right pr-3">
                                <?= Html::a(FAS::icon('eye') . ' ' . Yii::t('frontend', 'View'), $links[$key][1], [
                                    'class' => 'btn btn-info btn-sm text-nowrap my-1',
                                    'aria-label' => Yii::t('frontend', 'View') . ' ' . $links[$key][0],
                                ]) ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="card-footer">
                <?= Html::errorSummary($applicant) ?>
                <?php if ($final): ?>
                    <p class="text-success"><?= Yii::t('frontend', 'Registration has been finalized.') ?></p>
                    <?php if (!$completeness['complete']): ?>
                        <p class="alert alert-warning"><?= Yii::t('frontend', 'Finalized registration has incomplete data.') ?></p>
                    <?php endif; ?>
                    <?= Html::a(Yii::t('frontend', 'Print registration packet'), ['print-document', 'id' => $applicant->id], ['class' => 'btn btn-outline-primary my-1 mr-2']) ?>
                    <?= Html::a(Yii::t('frontend', 'Print participant card'), ['print-card', 'id' => $applicant->id], ['class' => 'btn btn-outline-primary my-1 mr-2']) ?>
                <?php elseif ($editable): ?>
                    <?php if (!$completeness['complete']): ?>
                        <p class="alert alert-warning" role="alert"><?= Html::encode(Yii::t('frontend',
                            'Registration data is only {percent}% complete. You may finalize, but incomplete data cannot be edited afterward.', ['percent' => $percent])) ?></p>
                    <?php endif; ?>
                    <div class="d-flex flex-wrap align-items-center justify-content-between">
                        <span class="mr-2 my-1">
                            <?= $completeness['complete'] ? Yii::t('frontend', 'All required data is complete.')
                                : Yii::t('frontend', 'Some registration data is incomplete.') ?>
                        </span>
                        <?= Html::beginForm(['finalize', 'id' => $applicant->id], 'post', ['id' => 'registration-finalize']) ?>
                        <?= Html::hiddenInput('expectedVersion', (string) $applicant->verlock) ?>
                        <?= Html::submitButton(FAS::icon('check') . ' ' . Yii::t('frontend', 'Finalize'), [
                            'class' => 'btn btn-success',
                            'data-confirm' => $completeness['complete']
                                ? Yii::t('frontend', 'Finalize this registration? The data will become read-only.')
                                : Yii::t('frontend', 'Some registration data is incomplete. Finalize anyway? The data will become read-only.'),
                        ]) ?>
                        <?= Html::endForm() ?>
                    </div>
                <?php else: ?>
                    <?= Yii::t('frontend', 'Registration for this event is closed.') ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
<?php endif; ?>
<?php if ($applications): ?>
    <section class="card">
        <div class="card-header">
            <h2 class="card-title"><?= Yii::t('frontend', 'Other registrations') ?></h2>
        </div>
        <ul class="list-group list-group-flush">
            <?php foreach ($applications as $application): ?>
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <?= Html::a(Html::encode($application->event?->title ?: Yii::t('frontend', 'Application')),
                        ['view', 'id' => $application->id], ['class' => 'text-break mr-3']) ?>
                    <span class="badge badge-<?= $application->isFinalized() ? 'success' : 'secondary' ?>">
                        <?= $application->isFinalized() ? Yii::t('frontend', 'Finalized') : Yii::t('frontend', 'Draft') ?>
                    </span>
                </li>
            <?php endforeach; ?>
        </ul>
    </section>
<?php endif; ?>
