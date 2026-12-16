<?php

use common\assets\Flot;
use common\models\Applicant;
use rmrevin\yii\fontawesome\FAS;
use yii\helpers\Html;
use yii\helpers\Json;

$this->title = Yii::t('backend', 'Dashboard');

$cards = [
    'received' => [Yii::t('backend', 'Applications received'), 'bg-info', 'inbox', []],
    'finalized' => [Yii::t('backend', 'Finalized'), 'bg-success', 'check-circle',
        ['final_status' => Applicant::FINAL_STATUS_YES]],
    'pending' => [Yii::t('backend', 'Pending confirmation'), 'bg-warning', 'clock',
        ['approval_status' => Applicant::APPROVAL_STATUS_UNCONFIRM]],
    'approved' => [Yii::t('backend', 'Approved'), 'bg-primary', 'user-check',
        ['approval_status' => Applicant::APPROVAL_STATUS_APPROVE]],
];
if ($activity['days'] !== []) {
    Flot::register($this);
    $series = [
        ['label' => $cards['received'][0], 'color' => '#007bff', 'data' => []],
        ['label' => $cards['finalized'][0], 'color' => '#28a745', 'data' => []],
    ];
    $ticks = [];
    $step = max(1, (int) ceil(count($activity['days']) / 8));
    foreach (array_keys($activity['days']) as $index => $day) {
        $series[0]['data'][] = [$index - 0.2, $activity['days'][$day]['received']];
        $series[1]['data'][] = [$index + 0.2, $activity['days'][$day]['finalized']];
        if ($index % $step === 0) {
            $ticks[] = [$index, $day];
        }
    }
    $data = Json::htmlEncode($series);
    $axis = Json::htmlEncode($ticks);
    $this->registerJs("if ($.plot) {
        $.plot($('#applicant-activity-chart'), $data, {
            series: {bars: {show: true, barWidth: 0.34, align: 'center', fill: 0.8}},
            xaxis: {ticks: $axis},
            yaxis: {min: 0, tickDecimals: 0},
            grid: {borderWidth: 0},
            legend: {position: 'nw'}
        });
    }");
}
?>

<div class="card">
    <div class="card-body">
        <?= Html::beginForm(['/dashboard/index'], 'get', ['class' => 'form-inline']) ?>
        <?= Html::label(Yii::t('backend', 'Event'), 'dashboard-event', ['class' => 'mr-2']) ?>
        <?= Html::dropDownList('event_id', $event?->id, $events, [
            'id' => 'dashboard-event',
            'class' => 'custom-select mr-2',
            'prompt' => Yii::t('backend', 'All events'),
        ]) ?>
        <?= Html::submitButton(Yii::t('backend', 'Apply'), ['class' => 'btn btn-primary']) ?>
        <?= Html::endForm() ?>
        <?php if ($events === []): ?>
            <p class="text-muted mb-0 mt-2"><?= Html::encode(Yii::t('backend', 'No events have been configured.')) ?></p>
        <?php endif; ?>
    </div>
</div>

<div class="row">
    <?php foreach ($cards as $key => [$label, $color, $icon, $filters]): ?>
        <div class="col-sm-6 col-xl-3">
            <div class="small-box <?= Html::encode($color) ?>" data-metric="<?= Html::encode($key) ?>">
                <div class="inner">
                    <h3><?= Html::encode(Yii::$app->formatter->asInteger($counts[$key])) ?></h3>
                    <p><?= Html::encode($label) ?></p>
                </div>
                <div class="icon"><?= FAS::icon($icon, ['aria-hidden' => 'true']) ?></div>
                <?php if ($canViewApplicants): ?>
                    <?php if ($event !== null): ?>
                        <?php $filters['event_id'] = $event->id; ?>
                    <?php endif; ?>
                    <?= Html::a(Html::encode(Yii::t('backend', 'View applicants')) . ' '
                        . FAS::icon('arrow-circle-right', ['aria-hidden' => 'true']),
                        ['/applicant/index', 'ApplicantSearch' => $filters],
                        ['class' => 'small-box-footer', 'aria-label' => $label]) ?>
                <?php endif; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<div class="card">
    <div class="card-header">
        <h2 class="card-title"><?= Html::encode(Yii::t('backend', 'Daily applicant activity')) ?></h2>
    </div>
    <div class="card-body">
        <p class="text-muted">
            <?= Html::encode(Yii::t('backend', '{from} to {to} · Jakarta time', [
                'from' => $activity['from'], 'to' => $activity['to'],
            ])) ?>
        </p>
        <?php if ($activity['days'] === []): ?>
            <p class="mb-0"><?= Html::encode(Yii::t('backend', 'No applicant activity in this period.')) ?></p>
        <?php else: ?>
            <div class="row">
                <div class="col-lg-8">
                    <div id="applicant-activity-chart" style="height: 260px;" aria-hidden="true"></div>
                </div>
                <div class="col-lg-4 table-responsive">
                    <table class="table table-sm">
                        <thead>
                        <tr>
                            <th scope="col"><?= Html::encode(Yii::t('backend', 'Date')) ?></th>
                            <th scope="col"><?= Html::encode($cards['received'][0]) ?></th>
                            <th scope="col"><?= Html::encode($cards['finalized'][0]) ?></th>
                        </tr>
                        </thead>
                        <tbody>
                        <?php foreach (array_reverse($activity['days'], true) as $day => $countsForDay): ?>
                            <tr data-day="<?= Html::encode($day) ?>">
                                <th scope="row"><?= Html::encode($day) ?></th>
                                <td><?= Html::encode(Yii::$app->formatter->asInteger($countsForDay['received'])) ?></td>
                                <td><?= Html::encode(Yii::$app->formatter->asInteger($countsForDay['finalized'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
