<?php

use common\models\Applicant;
use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = Yii::t('frontend', 'Registration packet');
$details = [
    'options' => ['tag' => 'dl', 'class' => 'registration-print-details'],
    'template' => '<div><dt>{label}</dt><dd>: {value}</dd></div>',
];
$familyTypes = [
    1 => Yii::t('frontend', 'Father'),
    2 => Yii::t('frontend', 'Mother'),
    3 => Yii::t('frontend', 'Guardian'),
];
$genders = [
    Applicant::GENDER_STATUS_MALE => Yii::t('frontend', 'Male'),
    Applicant::GENDER_STATUS_FEMALE => Yii::t('frontend', 'Female'),
];
?>
<article id="registration-print-document" class="registration-print-sheet bg-white mx-auto">
    <?= $this->render('_print-identity', compact('applicant', 'eventTitle', 'officeTitle', 'hasPortrait')) ?>

    <section class="registration-print-section" aria-labelledby="print-biodata">
        <h2 id="print-biodata"><?= Html::encode(Yii::t('frontend', 'Biodata')) ?></h2>
        <?= DetailView::widget([
            'model' => $applicant,
            'attributes' => [
                ['attribute' => 'identity_number', 'label' => Yii::t('frontend', 'Identity number')],
                ['attribute' => 'birth_place', 'label' => Yii::t('frontend', 'Place of birth')],
                ['attribute' => 'date_birth', 'label' => Yii::t('frontend', 'Date of birth'), 'format' => 'date'],
                ['label' => Yii::t('frontend', 'Gender'), 'value' => $genders[$applicant->gender_status] ?? null],
                ['label' => Yii::t('frontend', 'Religion'), 'value' => $religion],
                ['attribute' => 'address_street', 'label' => Yii::t('frontend', 'Address')],
                ['attribute' => 'address_city', 'label' => Yii::t('frontend', 'City / regency')],
                ['attribute' => 'phone_number', 'label' => Yii::t('frontend', 'Phone number')],
                'email',
                ['attribute' => 'height', 'label' => Yii::t('frontend', 'Height (cm)')],
                ['attribute' => 'weight', 'label' => Yii::t('frontend', 'Weight (kg)')],
                ['attribute' => 'head_circle', 'label' => Yii::t('frontend', 'Head circumference (cm)')],
            ],
        ] + $details) ?>
    </section>

    <section class="registration-print-section" aria-labelledby="print-schools">
        <h2 id="print-schools"><?= Html::encode(Yii::t('frontend', 'Previous school')) ?></h2>
        <?php if ($schools === []): ?>
            <p><?= Html::encode(Yii::t('frontend', 'No data yet.')) ?></p>
        <?php endif; ?>
        <?php foreach ($schools as $school): ?>
            <?= DetailView::widget([
                'model' => $school,
                'attributes' => [
                    ['attribute' => 'title', 'label' => Yii::t('frontend', 'School name')],
                    ['label' => Yii::t('frontend', 'Education level'), 'value' => $school->educationalStage?->title],
                    ['attribute' => 'national_school_principal_number', 'label' => Yii::t('frontend', 'National school number (NPSN)')],
                    ['attribute' => 'national_registration_number', 'label' => Yii::t('frontend', 'National student number (NISN)')],
                    ['attribute' => 'address_street', 'label' => Yii::t('frontend', 'Address')],
                ],
            ] + $details) ?>
        <?php endforeach; ?>
    </section>

    <section class="registration-print-section" aria-labelledby="print-family">
        <h2 id="print-family"><?= Html::encode(Yii::t('frontend', 'Family')) ?></h2>
        <?php if ($families === []): ?>
            <p><?= Html::encode(Yii::t('frontend', 'No data yet.')) ?></p>
        <?php endif; ?>
        <?php foreach ($families as $family): ?>
            <?= DetailView::widget([
                'model' => $family,
                'attributes' => [
                    ['label' => Yii::t('frontend', 'Family relationship'), 'value' => $familyTypes[$family->family_type] ?? null],
                    ['attribute' => 'title', 'label' => Yii::t('frontend', 'Full name')],
                    ['label' => Yii::t('frontend', 'Occupation'), 'value' => $family->occupation?->title],
                    ['attribute' => 'address_street', 'label' => Yii::t('frontend', 'Address')],
                    ['attribute' => 'phone_number', 'label' => Yii::t('frontend', 'Phone number')],
                ],
            ] + $details) ?>
        <?php endforeach; ?>
    </section>

    <section class="registration-print-section" aria-labelledby="print-grades">
        <h2 id="print-grades"><?= Html::encode(Yii::t('frontend', 'Grades')) ?></h2>
        <?php if ($grades === []): ?>
            <p><?= Html::encode(Yii::t('frontend', 'No data yet.')) ?></p>
        <?php else: ?>
            <table class="registration-print-table">
                <thead class="thead-light">
                <tr>
                    <th scope="col"><?= Html::encode(Yii::t('frontend', 'Semester')) ?></th>
                    <th scope="col"><?= Html::encode(Yii::t('frontend', 'Course')) ?></th>
                    <th scope="col" class="text-right"><?= Html::encode(Yii::t('frontend', 'Grade')) ?></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($grades as $grade): ?>
                    <tr>
                        <td><?= Html::encode($grade->semester?->title) ?></td>
                        <td><?= Html::encode($grade->course?->title ?? $grade->title) ?></td>
                        <td class="text-right"><?= $grade->grade === null ? '—' : Html::encode(Yii::$app->formatter->asDecimal($grade->grade, 2)) ?></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
                <?php if ($averageGrade !== null): ?>
                    <tfoot>
                    <tr>
                        <th scope="row" colspan="2"><?= Html::encode(Yii::t('frontend', 'Average grade')) ?></th>
                        <td class="text-right font-weight-bold"><?= Html::encode(Yii::$app->formatter->asDecimal($averageGrade, 2)) ?></td>
                    </tr>
                    </tfoot>
                <?php endif; ?>
            </table>
        <?php endif; ?>
    </section>

    <section class="registration-print-section" aria-labelledby="print-documents">
        <h2 id="print-documents"><?= Html::encode(Yii::t('frontend', 'Documents')) ?></h2>
        <?php if ($documents === []): ?>
            <p><?= Html::encode(Yii::t('frontend', 'No data yet.')) ?></p>
        <?php else: ?>
            <ul class="list-group mb-0">
                <?php foreach ($documents as $document): ?>
                    <li class="list-group-item py-2 registration-print-keep"><?= Html::encode($document->document?->title ?? $document->title) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <footer class="registration-print-declaration registration-print-keep">
        <p>Dengan ini saya menyatakan bahwa data yang diisikan adalah benar. Jika di kemudian hari ditemukan kesalahan, saya siap menerima segala konsekuensi yang diputuskan oleh pihak sekolah.</p>
        <div class="row text-center">
            <div class="col-6">
                <p><?= Html::encode(Yii::t('frontend', 'Parent or guardian')) ?></p>
                <div class="registration-print-signature border-bottom mx-2"></div>
            </div>
            <div class="col-6">
                <p><?= Html::encode(Yii::t('frontend', 'Applicant')) ?></p>
                <div class="registration-print-signature border-bottom mx-2"></div>
                <p class="mb-0 mt-2"><?= Html::encode($applicant->title) ?></p>
            </div>
        </div>
    </footer>
</article>
