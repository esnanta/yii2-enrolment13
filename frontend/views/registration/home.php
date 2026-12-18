<?php

use rmrevin\yii\fontawesome\FAS;
use yii\helpers\Html;

$this->title = Yii::t('frontend', 'SMA Negeri Modal Bangsa Arun');
$guest = Yii::$app->user->isGuest;
$utc = new DateTimeZone('UTC');
$formatter = clone Yii::$app->formatter;
$formatter->timeZone = 'Asia/Jakarta';

$this->registerCss(<<<'CSS'
.enrolment-home { max-width: 70rem; }
.enrolment-hero { background: linear-gradient(110deg, #143657, #185a78); }
.enrolment-schedule { border-top: .25rem solid #b5c8d6; }
.enrolment-schedule-open { border-top-color: #218552; }
.enrolment-schedule-upcoming { border-top-color: #207588; }
.enrolment-countdown-slot { background: #edf4f8; color: #173b5a; }
.enrolment-countdown-slot strong { font-variant-numeric: tabular-nums; }
CSS);

if ($upcomingEvent !== null) {
    $startsAt = new DateTimeImmutable($upcomingEvent->date_start, $utc);
    $this->registerJs(<<<'JS'
const timer = document.getElementById('enrolment-countdown');
const target = Number(timer.dataset.start);
const initialTime = Number(timer.dataset.now);
const renderedAt = performance.now();
let interval;

function updateCountdown() {
    const now = initialTime + (performance.now() - renderedAt) / 1000;
    const remaining = Math.max(0, Math.ceil(target - now));
    if (remaining === 0) {
        clearInterval(interval);
        timer.hidden = true;
        document.getElementById('enrolment-countdown-ended').hidden = false;
        return;
    }

    const parts = [
        Math.floor(remaining / 86400),
        Math.floor(remaining / 3600) % 24,
        Math.floor(remaining / 60) % 60,
        remaining % 60,
    ];
    timer.querySelectorAll('[data-countdown-value]').forEach((part, index) => {
        part.textContent = String(parts[index]).padStart(2, '0');
    });
    timer.hidden = false;
}

interval = window.setInterval(updateCountdown, 1000);
updateCountdown();
JS);
}
?>

<div class="enrolment-home mx-auto pb-3">
    <header class="enrolment-hero rounded-lg text-white p-4 p-md-5 mb-4">
        <h1 class="font-weight-bold mb-3"><?= Html::encode($this->title) ?></h1>
        <?php if ($guest): ?>
            <?php if ($openEvent !== null): ?>
                <?= Html::a(Yii::t('frontend', 'Create account'), ['/user/sign-in/signup'], ['class' => 'btn btn-light mr-2']) ?>
            <?php endif; ?>
            <?= Html::a(Yii::t('frontend', 'Login'), ['/registration/index'], ['class' => 'btn ' . ($openEvent ? 'btn-outline-light' : 'btn-light')]) ?>
        <?php else: ?>
            <?= Html::a(Yii::t('frontend', 'Registration'), ['/registration/index'], ['class' => 'btn btn-light']) ?>
        <?php endif; ?>
    </header>

    <div class="row">
        <?php if ($openEvent !== null): ?>
            <?php $endsAt = new DateTimeImmutable($openEvent->date_end, $utc); ?>
            <div class="<?= $upcomingEvent ? 'col-lg-6' : 'col-12' ?> mb-3">
                <section class="card enrolment-schedule enrolment-schedule-open shadow-sm h-100" aria-labelledby="enrolment-open-title">
                    <div class="card-body p-4">
                        <p class="text-success font-weight-bold mb-2">
                            <?= FAS::icon('check-circle', ['class' => 'mr-1', 'aria-hidden' => 'true']) ?>
                            <?= Html::encode(Yii::t('frontend', 'Registration is open.')) ?>
                        </p>
                        <h2 class="h4 mb-3" id="enrolment-open-title"><?= Html::encode($openEvent->title) ?></h2>
                        <p class="mb-1 text-muted"><?= Html::encode(Yii::t('frontend', 'Registration closes on')) ?></p>
                        <time class="h5 mb-0 d-block" datetime="<?= $endsAt->format(DATE_ATOM) ?>">
                            <?= Html::encode($formatter->asDatetime($endsAt->getTimestamp(), 'php:d-m-Y H:i') . ' WIB') ?>
                        </time>
                    </div>
                </section>
            </div>
        <?php endif; ?>

        <?php if ($upcomingEvent !== null): ?>
            <div class="<?= $openEvent ? 'col-lg-6' : 'col-12' ?> mb-3">
                <section class="card enrolment-schedule enrolment-schedule-upcoming shadow-sm h-100" aria-labelledby="enrolment-upcoming-title">
                    <div class="card-body p-4">
                        <p class="text-info font-weight-bold mb-2">
                            <?= FAS::icon('clock', ['class' => 'mr-1', 'aria-hidden' => 'true']) ?>
                            <?= Html::encode(Yii::t('frontend', 'Coming soon')) ?>
                        </p>
                        <h2 class="h4 mb-3" id="enrolment-upcoming-title"><?= Html::encode($upcomingEvent->title) ?></h2>
                        <p class="mb-1 text-muted"><?= Html::encode(Yii::t('frontend', 'Scheduled registration start')) ?></p>
                        <time class="h5 d-block" datetime="<?= $startsAt->format(DATE_ATOM) ?>">
                            <?= Html::encode($formatter->asDatetime($startsAt->getTimestamp(), 'php:d-m-Y H:i') . ' WIB') ?>
                        </time>
                        <div id="enrolment-countdown" class="row mx-n1 mt-3" role="timer" aria-live="off"
                             data-start="<?= $startsAt->getTimestamp() ?>" data-now="<?= $now ?>" hidden>
                            <?php foreach (['Days', 'Hours', 'Minutes', 'Seconds'] as $unit): ?>
                                <div class="col-3 px-1">
                                    <div class="enrolment-countdown-slot rounded text-center py-2">
                                        <strong class="h5 d-block mb-0" data-countdown-value></strong>
                                        <small><?= Html::encode(Yii::t('frontend', $unit)) ?></small>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <p id="enrolment-countdown-ended" class="mt-3 mb-0" role="status" hidden>
                            <?= Html::encode(Yii::t('frontend', 'Refresh this page to check registration status.')) ?>
                        </p>
                    </div>
                </section>
            </div>
        <?php endif; ?>

        <?php if ($openEvent === null && $upcomingEvent === null): ?>
            <div class="col-12 mb-3">
                <section class="card enrolment-schedule shadow-sm">
                    <div class="card-body p-4">
                        <h2 class="h4 mb-0"><?= Html::encode(Yii::t('frontend', 'Registration is closed.')) ?></h2>
                        <?php if ($currentEvent !== null): ?>
                            <p class="text-muted mt-2 mb-0"><?= Html::encode($currentEvent->title) ?></p>
                        <?php endif; ?>
                    </div>
                </section>
            </div>
        <?php endif; ?>
    </div>
</div>
