<?php

use common\models\Applicant;
use yii\helpers\Html;
use yii\widgets\DetailView;

$this->title = Yii::t('frontend', 'Registration packet');
$tableOptions = ['class' => 'table table-sm table-bordered'];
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
<article id="registration-print-document">
    <?= $this->render('_print-identity', compact('applicant', 'eventTitle', 'officeTitle', 'hasPortrait')) ?>

    <section aria-labelledby="print-biodata">
        <h2 id="print-biodata" class="h5"><?= Html::encode(Yii::t('frontend', 'Biodata')) ?></h2>
        <?= DetailView::widget([
            'model' => $applicant,
            'options' => $tableOptions,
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
            ],
        ]) ?>
    </section>

    <section aria-labelledby="print-schools">
        <h2 id="print-schools" class="h5"><?= Html::encode(Yii::t('frontend', 'Previous school')) ?></h2>
        <?php if ($schools === []): ?>
            <p><?= Html::encode(Yii::t('frontend', 'No data yet.')) ?></p>
        <?php endif; ?>
        <?php foreach ($schools as $school): ?>
            <?= DetailView::widget([
                'model' => $school,
                'options' => $tableOptions,
                'attributes' => [
                    ['attribute' => 'title', 'label' => Yii::t('frontend', 'School name')],
                    ['label' => Yii::t('frontend', 'Education level'), 'value' => $school->educationalStage?->title],
                    ['attribute' => 'national_school_principal_number', 'label' => Yii::t('frontend', 'National school number (NPSN)')],
                    ['attribute' => 'national_registration_number', 'label' => Yii::t('frontend', 'National student number (NISN)')],
                    ['attribute' => 'date_graduation', 'label' => Yii::t('frontend', 'Graduation date'), 'format' => 'date'],
                    ['attribute' => 'address_street', 'label' => Yii::t('frontend', 'Address')],
                ],
            ]) ?>
        <?php endforeach; ?>
    </section>

    <section aria-labelledby="print-family">
        <h2 id="print-family" class="h5"><?= Html::encode(Yii::t('frontend', 'Family')) ?></h2>
        <?php if ($families === []): ?>
            <p><?= Html::encode(Yii::t('frontend', 'No data yet.')) ?></p>
        <?php endif; ?>
        <?php foreach ($families as $family): ?>
            <?= DetailView::widget([
                'model' => $family,
                'options' => $tableOptions,
                'attributes' => [
                    ['label' => Yii::t('frontend', 'Family relationship'), 'value' => $familyTypes[$family->family_type] ?? null],
                    ['attribute' => 'title', 'label' => Yii::t('frontend', 'Full name')],
                    ['label' => Yii::t('frontend', 'Occupation'), 'value' => $family->occupation?->title],
                    ['attribute' => 'address_street', 'label' => Yii::t('frontend', 'Address')],
                    ['attribute' => 'phone_number', 'label' => Yii::t('frontend', 'Phone number')],
                ],
            ]) ?>
        <?php endforeach; ?>
    </section>

    <section aria-labelledby="print-grades">
        <h2 id="print-grades" class="h5"><?= Html::encode(Yii::t('frontend', 'Grades')) ?></h2>
        <?php if ($grades === []): ?>
            <p><?= Html::encode(Yii::t('frontend', 'No data yet.')) ?></p>
        <?php else: ?>
            <table class="table table-sm table-bordered">
                <thead>
                <tr>
                    <th scope="col"><?= Html::encode(Yii::t('frontend', 'Semester')) ?></th>
                    <th scope="col"><?= Html::encode(Yii::t('frontend', 'Course')) ?></th>
                    <th scope="col"><?= Html::encode(Yii::t('frontend', 'Grade')) ?></th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($grades as $grade): ?>
                    <tr>
                        <td><?= Html::encode($grade->semester?->title) ?></td>
                        <td><?= Html::encode($grade->course?->title ?? $grade->title) ?></td>
                        <td><?= Html::encode(Yii::$app->formatter->asDecimal($grade->grade, 2)) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if ($averageGrade !== null): ?>
                    <tr>
                        <th scope="row" colspan="2"><?= Html::encode(Yii::t('frontend', 'Average grade')) ?></th>
                        <td><?= Html::encode(Yii::$app->formatter->asDecimal($averageGrade, 2)) ?></td>
                    </tr>
                <?php endif; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </section>

    <section aria-labelledby="print-documents">
        <h2 id="print-documents" class="h5"><?= Html::encode(Yii::t('frontend', 'Documents')) ?></h2>
        <?php if ($documents === []): ?>
            <p><?= Html::encode(Yii::t('frontend', 'No data yet.')) ?></p>
        <?php else: ?>
            <ul>
                <?php foreach ($documents as $document): ?>
                    <li><?= Html::encode($document->document?->title ?? $document->title) ?></li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </section>

    <footer class="border-top pt-3 mt-4 registration-print-keep">
        <p><?= Html::encode(Yii::t('frontend', 'I declare that the information in this application is correct.')) ?></p>
        <div class="row text-center">
            <div class="col-6">
                <p><?= Html::encode(Yii::t('frontend', 'Parent or guardian')) ?></p>
                <div class="registration-print-signature"></div>
                <p>(........................................)</p>
            </div>
            <div class="col-6">
                <p><?= Html::encode(Yii::t('frontend', 'Applicant')) ?></p>
                <div class="registration-print-signature"></div>
                <p><?= Html::encode($applicant->title) ?></p>
            </div>
        </div>
    </footer>
</article>
