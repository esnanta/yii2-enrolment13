<?php

use yii\helpers\Html;

$this->title = Yii::t('frontend', 'New student admissions');
$isOpen = $event?->isRegistrationOpen();
?>
<section class="jumbotron mb-4">
    <h1><?= Html::encode($this->title) ?></h1>
    <?php if ($event !== null): ?>
        <h2 class="h4"><?= Html::encode($event->title) ?></h2>
        <?php if ($event->date_start && $event->date_end): ?>
            <?php $jakarta = new DateTimeZone('Asia/Jakarta'); ?>
            <p><?= Html::encode(Yii::t('frontend', '{start} to {end} WIB', [
                'start' => (new DateTimeImmutable($event->date_start, new DateTimeZone('UTC')))->setTimezone($jakarta)->format('d-m-Y'),
                'end' => (new DateTimeImmutable($event->date_end, new DateTimeZone('UTC')))->setTimezone($jakarta)->format('d-m-Y'),
            ])) ?></p>
        <?php endif; ?>
    <?php endif; ?>
    <p class="lead"><?= Html::encode($isOpen ? Yii::t('frontend', 'Registration is open.') : Yii::t('frontend', 'Registration is closed.')) ?></p>
    <?php if (Yii::$app->user->isGuest): ?>
        <?php if ($isOpen): ?>
            <?= Html::a(Yii::t('frontend', 'Create account'), ['/user/sign-in/signup'], ['class' => 'btn btn-primary mr-2']) ?>
        <?php endif; ?>
        <?= Html::a(Yii::t('frontend', 'Login'), ['/registration/index'], ['class' => $isOpen ? 'btn btn-outline-primary' : 'btn btn-primary']) ?>
    <?php else: ?>
        <?= Html::a(Yii::t('frontend', 'Registration'), ['index'], ['class' => 'btn btn-primary']) ?>
    <?php endif; ?>
</section>
