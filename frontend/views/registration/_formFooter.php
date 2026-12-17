<?php

use rmrevin\yii\fontawesome\FAS;
use yii\helpers\Html;

?>
<div class="card-footer">
    <?= Html::submitButton(
        FAS::icon($detail->isNewRecord ? 'plus' : 'save') . ' '
            . ($detail->isNewRecord ? Yii::t('frontend', 'Create') : Yii::t('frontend', 'Update')),
        ['class' => $detail->isNewRecord ? 'btn btn-success mr-2' : 'btn btn-primary mr-2']
    ) ?>
    <?= Html::a(Yii::t('frontend', 'Cancel'), $cancelRoute ?? ['index', 'id' => $applicant->id], ['class' => 'btn btn-secondary']) ?>
</div>
