<?php

use rmrevin\yii\fontawesome\FAS;
use yii\helpers\Html;

?>
<div class="card-header d-flex flex-wrap align-items-center">
    <?= Html::a(FAS::icon('arrow-left') . ' ' . Yii::t('frontend', 'Back'),
        $backRoute ?? ['index', 'id' => $applicant->id], ['class' => 'btn btn-secondary mr-2 my-1']) ?>
    <?php if ($editable): ?>
        <?= Html::a(FAS::icon('edit') . ' ' . Yii::t('frontend', 'Update'),
            ['update', 'id' => $applicant->id, 'detailId' => $detail->id],
            ['class' => 'btn btn-primary mr-2 my-1']) ?>
    <?php endif; ?>
    <?= $download ?? '' ?>
</div>
