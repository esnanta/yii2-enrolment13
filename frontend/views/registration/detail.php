<?php

use common\models\RegistrationDetails;
use common\models\RegistrationDocuments;
use yii\bootstrap4\ActiveForm;
use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = $title;
$labels = [
    'educational_stage_id' => 'Jenjang pendidikan',
    'title' => $section === 'school' ? 'Nama sekolah' : 'Nama lengkap',
    'national_school_principal_number' => 'Nomor Pokok Sekolah Nasional (NPSN)',
    'school_status' => 'Status sekolah',
    'national_registration_number' => 'Nomor Induk Siswa Nasional (NISN)',
    'school_registration_number' => 'Nomor induk di sekolah',
    'tuition_payer' => 'Penanggung biaya pendidikan',
    'study_time_length' => 'Lama studi',
    'date_graduation' => 'Tanggal lulus',
    'certificate_serial_number' => 'Nomor seri ijazah',
    'examination_serial_number' => 'Nomor seri hasil ujian',
    'examination_card_number' => 'Nomor peserta ujian',
    'address_street' => 'Alamat',
    'address_village' => 'Desa / kelurahan',
    'address_sub_district' => 'Kecamatan',
    'address_city' => 'Kota / kabupaten',
    'address_province' => 'Provinsi',
    'residence_id' => 'Tempat tinggal',
    'transportation_id' => 'Transportasi',
    'distance' => 'Jarak',
    'phone_number' => 'Nomor telepon',
    'description' => 'Keterangan',
    'family_type' => 'Hubungan keluarga',
    'identity_number' => 'Nomor identitas',
    'birth_place' => 'Tempat lahir',
    'date_birth' => 'Tanggal lahir',
    'religion_id' => 'Agama',
    'citizenship_status' => 'Kewarganegaraan',
    'occupation_id' => 'Pekerjaan',
    'income_id' => 'Penghasilan',
    'semester_id' => 'Semester',
    'course_id' => 'Mata pelajaran',
    'grade' => 'Nilai',
    'document_id' => 'Jenis dokumen',
];
?>
<p><?= Html::a('Kembali ke pendaftaran', ['view', 'id' => $applicant->id]) ?></p>
<h1><?= Html::encode($title) ?></h1>
<?php if ($rows !== []): ?>
<div class="card">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
            <tr>
                <?php foreach ($summaryFields as $field): ?>
                    <th scope="col"><?= Html::encode($labels[$field] ?? $detail->getAttributeLabel($field)) ?></th>
                <?php endforeach; ?>
                <th scope="col">Aksi</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($rows as $row): ?>
                <tr>
                    <?php foreach ($summaryFields as $field): ?>
                        <td><?= Html::encode($options[$field][$row->$field] ?? $row->$field) ?></td>
                    <?php endforeach; ?>
                    <td>
                        <?= Html::a($editable ? 'Ubah' : 'Lihat', ['detail', 'id' => $applicant->id, 'section' => $section, 'detailId' => $row->id]) ?>
                        <?php if ($section === 'document' && RegistrationDocuments::isManaged($row->file_name)): ?>
                            <?= Html::a('Unduh', ['download', 'id' => $applicant->id, 'detailId' => $row->id], ['class' => 'ml-2']) ?>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php else: ?>
    <p>Belum ada data.</p>
<?php endif; ?>

<?php if ($editable): ?>
<div class="card">
    <div class="card-body">
        <h2 class="h5"><?= $detail->isNewRecord ? 'Tambah data' : 'Ubah data' ?></h2>
        <?php $form = ActiveForm::begin(['id' => 'registration-detail', 'options' => ['enctype' => 'multipart/form-data']]); ?>
        <?= Html::hiddenInput('expectedVersion', (string) $applicant->verlock) ?>
        <?php if (!$detail->isNewRecord): ?>
            <?= Html::hiddenInput('detailVersion', (string) $detail->verlock) ?>
        <?php endif; ?>
        <?= $form->errorSummary($detail) ?>
        <?php foreach ($fields as $field): ?>
            <?php $input = $form->field($detail, $field)->label($labels[$field] ?? $detail->getAttributeLabel($field)); ?>
            <?php if (isset($options[$field])): ?>
                <?= $input->dropDownList($options[$field], ['prompt' => 'Pilih']) ?>
            <?php elseif (in_array($field, RegistrationDetails::DATE_FIELDS, true)): ?>
                <?= $input->input('date', ['value' => is_string($detail->$field) ? substr($detail->$field, 0, 10) : null]) ?>
            <?php elseif ($field === 'description'): ?>
                <?= $input->textarea(['rows' => 3]) ?>
            <?php else: ?>
                <?= $input->textInput($field === 'grade' ? ['inputmode' => 'decimal'] : []) ?>
            <?php endif; ?>
        <?php endforeach; ?>
        <?php if ($section === 'document'): ?>
            <div class="form-group">
                <?= Html::label('Dokumen PDF, JPG, atau PNG (maksimal 5 MB)', 'attachment') ?>
                <?= Html::fileInput('attachment', null, ['id' => 'attachment', 'class' => 'form-control-file',
                    'accept' => '.pdf,.jpg,.jpeg,.png']) ?>
            </div>
        <?php endif; ?>
        <?= Html::submitButton('Simpan', ['class' => 'btn btn-primary']) ?>
        <?php if (!$detail->isNewRecord): ?>
            <?= Html::a('Tambah data lain', ['detail', 'id' => $applicant->id, 'section' => $section], ['class' => 'btn btn-link']) ?>
        <?php endif; ?>
        <?php ActiveForm::end(); ?>
    </div>
</div>
<?php elseif (!$detail->isNewRecord): ?>
    <?= DetailView::widget([
        'model' => $detail,
        'attributes' => array_map(static fn (string $field): array => [
            'attribute' => $field,
            'label' => $labels[$field] ?? $detail->getAttributeLabel($field),
            'value' => $options[$field][$detail->$field] ?? $detail->$field,
            'format' => in_array($field, RegistrationDetails::DATE_FIELDS, true) ? 'date' : 'text',
        ], $fields),
    ]) ?>
<?php endif; ?>
