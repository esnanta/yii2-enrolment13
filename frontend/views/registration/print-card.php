<?php

use yii\helpers\Html;

$this->title = Yii::t('frontend', 'Participant card');
// Historical content restored from master, theme detail token 018.
// Update the schedule and requirements here before publishing a new intake.
$schedule = [
    'Pendaftaran Calon Siswa : Kamis, 01 Feb - Sabtu 10 Februari 2024',
    'Tes Tahap 1 : Sabtu, 17 Februari 2024, pukul 08.00 - Selesai',
    'Pengumuman Tes Tahap 1 : Rabu, 21 Februari 2024',
    'Tes Tahap 2 : Sabtu, 24 Februari 2024',
    'Pengumuman Tes Tahap 2 : Rabu, 28 Februari 2024',
    'Pendaftaran Ulang : 02 Maret - 06 Maret 2024, Pukul 08.30-15.00 (Sabtu, Pukul 08.30-14.00)',
];
$academic = [
    'Hari/Tanggal : Sabtu, 17 Februari 2024',
    'Mapel : Matematika, Bahasa Indonesia, IPA, Bahasa Inggris',
    'Sesi 1 : 08.00-10.00',
    'Sesi 2 : 10.30-12.30',
    'Lokasi : SMAN Modal Bangsa Arun',
];
$equipment = [
    'Kartu Peserta PPDB 2024/2025',
    'Laptop atau smartphone',
    'Pakaian Seragam Sekolah Asal dan Memakai Sepatu',
    'Alat Tulis : Pensil, Karet Penghapus, Rautan, Pulpen',
];
?>
<article id="registration-print-card" class="registration-print-sheet registration-print-card mx-auto bg-white">
    <?= $this->render('_print-identity', compact('applicant', 'eventTitle', 'officeTitle', 'hasPortrait')) ?>
    <table class="registration-print-table">
        <thead><tr><th><?= Html::encode(Yii::t('frontend', 'Education level')) ?></th><th><?= Html::encode(Yii::t('frontend', 'Previous school')) ?></th><th>NISN</th></tr></thead>
        <tbody>
        <?php foreach ($schools as $school): ?>
            <tr><td><?= Html::encode($school->educationalStage?->title ?: '—') ?></td><td><?= Html::encode($school->title ?: '—') ?></td><td><?= Html::encode($school->national_registration_number ?: '—') ?></td></tr>
        <?php endforeach; ?>
        <?php if (!$schools): ?><tr><td colspan="3">—</td></tr><?php endif; ?>
        </tbody>
    </table>
    <div class="registration-print-card-columns registration-print-keep">
        <section>
            <?php foreach (['Jadwal Kegiatan PPDB TP 2024/2025' => $schedule, 'Informasi Tes Tahap 1 (Akademik)' => $academic, 'Perlengkapan Peserta Tes' => $equipment] as $heading => $items): ?>
                <h2><?= Html::encode($heading) ?></h2>
                <ul class="registration-print-equipment">
                    <?php foreach ($items as $item): ?><li><?= Html::encode($item) ?></li><?php endforeach; ?>
                </ul>
            <?php endforeach; ?>
        </section>
        <section>
            <h2><?= Html::encode(Yii::t('frontend', 'Supervisor verification')) ?></h2>
            <table class="registration-print-table">
                <tbody>
                <?php foreach (['Tes Akademik', 'Kemampuan Bahasa', 'Wawancara', 'Baca Quran'] as $test): ?>
                    <tr><td><?= Html::encode($test) ?></td><td class="registration-print-verification"></td></tr>
                <?php endforeach; ?>
                </tbody>
            </table>
            <div class="text-center mt-3">
                <p class="mb-0">Lhokseumawe, ........................</p>
                <p class="mb-0">Panitia PPDB</p>
                <div class="registration-print-signature"></div>
                <p class="mb-0">(........................................)</p>
            </div>
        </section>
    </div>
</article>
