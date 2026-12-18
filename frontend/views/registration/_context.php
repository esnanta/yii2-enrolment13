<?php

use yii\helpers\Html;

?>
<div class="card" id="registration-context">
    <div class="card-body py-2">
        <div class="d-flex justify-content-between align-items-center">
            <div class="mr-3 text-break">
                <small class="text-muted d-block"><?= Yii::t('frontend', 'Applicant') ?></small>
                <strong><?= Html::encode($applicantName) ?></strong>
            </div>
            <div class="text-right text-break">
                <small class="text-muted d-block"><?= Yii::t('frontend', 'Event') ?></small>
                <strong><?= Html::encode($eventTitle) ?></strong>
            </div>
        </div>
    </div>
</div>
