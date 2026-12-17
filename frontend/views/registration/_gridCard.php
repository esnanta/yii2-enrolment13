<?php

use rmrevin\yii\fontawesome\FAS;
use yii\helpers\Html;

?>
<div class="card">
    <div class="card-header">
        <?php if ($editable): ?>
            <?= Html::a(FAS::icon('plus') . ' ' . Yii::t('frontend', 'Add New'),
                ['create', 'id' => $applicant->id], ['class' => 'btn btn-success']) ?>
        <?php else: ?>
            <span class="text-muted"><?= FAS::icon('lock') ?> <?= Yii::t('frontend', 'Read-only') ?></span>
        <?php endif; ?>
    </div>
    <div class="card-body p-0"><?= $content ?></div>
    <div class="card-footer"><?= getDataProviderSummary($dataProvider) ?></div>
</div>
