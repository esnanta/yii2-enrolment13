<?php

use common\models\Applicant;
use common\models\RegistrationDetails;
use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = $applicant->event?->title ?: 'Pendaftaran';
?>
<p><?= Html::a('Registrasi', ['index']) ?></p>
<h1><?= Html::encode($this->title) ?></h1>
<nav class="nav nav-pills mb-3" aria-label="Detail pendaftaran">
    <?php foreach (RegistrationDetails::sections() as $section => $label): ?>
        <?= Html::a(Html::encode($label), ['detail', 'id' => $applicant->id, 'section' => $section], ['class' => 'nav-link']) ?>
    <?php endforeach; ?>
</nav>
<?php if ($editable): ?>
    <?php $form = ActiveForm::begin(['id' => 'registration-draft', 'action' => ['update', 'id' => $applicant->id]]); ?>
    <?= Html::hiddenInput('expectedVersion', (string) $applicant->verlock) ?>
    <?= $form->errorSummary($applicant) ?>
    <?= $form->field($applicant, 'title')->textInput(['maxlength' => true])->label('Nama lengkap') ?>
    <?= $form->field($applicant, 'date_birth')->input('date', ['value' => substr((string) $applicant->date_birth, 0, 10)])->label('Tanggal lahir') ?>
    <?= $form->field($applicant, 'birth_place')->textInput()->label('Tempat lahir') ?>
    <?= $form->field($applicant, 'gender_status')->dropDownList([
        Applicant::GENDER_STATUS_MALE => 'Laki-laki',
        Applicant::GENDER_STATUS_FEMALE => 'Perempuan',
    ], ['prompt' => 'Pilih jika tersedia'])->label('Jenis kelamin') ?>
    <?= $form->field($applicant, 'phone_number')->input('tel')->label('Nomor telepon') ?>
    <?= $form->field($applicant, 'address_street')->textInput()->label('Alamat') ?>
    <?= $form->field($applicant, 'address_city')->textInput()->label('Kota / kabupaten') ?>
    <?= Html::submitButton('Simpan draf', ['class' => 'btn btn-primary']) ?>
    <?php ActiveForm::end(); ?>

    <?= Html::beginForm(['finalize', 'id' => $applicant->id], 'post', ['id' => 'registration-finalize', 'class' => 'mt-4']) ?>
    <?= Html::hiddenInput('expectedVersion', (string) $applicant->verlock) ?>
    <p>Simpan draf sebelum finalisasi. Nama lengkap, tanggal lahir, dan nomor telepon wajib diisi.</p>
    <?= Html::submitButton('Finalisasi', [
        'class' => 'btn btn-success',
        'data-confirm' => 'Finalisasi pendaftaran ini? Data akan menjadi hanya-baca.',
    ]) ?>
    <?= Html::endForm() ?>
<?php else: ?>
    <?php if ($applicant->isFinalized()): ?>
        <p class="alert alert-success">Pendaftaran telah difinalisasi.</p>
    <?php else: ?>
        <p>Pendaftaran untuk event ini sedang ditutup.</p>
    <?php endif; ?>
    <?= DetailView::widget([
        'model' => $applicant,
        'attributes' => [
            'record_number:text:Nomor pendaftaran',
            'title:text:Nama lengkap',
            ['label' => 'Tanggal lahir', 'value' => $applicant->date_birth ? substr($applicant->date_birth, 0, 10) : null],
            'phone_number:text:Nomor telepon',
            'address_street:text:Alamat',
            'address_city:text:Kota / kabupaten',
        ],
    ]) ?>
<?php endif; ?>
