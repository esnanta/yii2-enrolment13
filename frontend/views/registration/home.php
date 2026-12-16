<?php

use yii\helpers\Html;

$this->title = 'Penerimaan Peserta Didik Baru';
$isOpen = $event?->isRegistrationOpen();
?>
<section class="jumbotron mb-4">
    <h1><?= Html::encode($this->title) ?></h1>
    <?php if ($event !== null): ?>
        <h2 class="h4"><?= Html::encode($event->title) ?></h2>
        <?php if ($event->date_start && $event->date_end): ?>
            <?php $jakarta = new DateTimeZone('Asia/Jakarta'); ?>
            <p><?= Html::encode((new DateTimeImmutable($event->date_start, new DateTimeZone('UTC')))
                ->setTimezone($jakarta)->format('d-m-Y')) ?> sampai
                <?= Html::encode((new DateTimeImmutable($event->date_end, new DateTimeZone('UTC')))
                    ->setTimezone($jakarta)->format('d-m-Y')) ?> WIB</p>
        <?php endif; ?>
    <?php endif; ?>
    <p class="lead"><?= $isOpen ? 'Pendaftaran sedang dibuka.' : 'Pendaftaran sedang ditutup.' ?></p>
    <?php if (Yii::$app->user->isGuest): ?>
        <?php if ($isOpen): ?>
            <?= Html::a('Buat akun', ['/user/sign-in/signup'], ['class' => 'btn btn-primary mr-2']) ?>
        <?php endif; ?>
        <?= Html::a('Masuk', ['/registration/index'], ['class' => $isOpen ? 'btn btn-outline-primary' : 'btn btn-primary']) ?>
    <?php else: ?>
        <?= Html::a('Pendaftaran saya', ['index'], ['class' => 'btn btn-primary']) ?>
    <?php endif; ?>
</section>
