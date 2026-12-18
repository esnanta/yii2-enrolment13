<?php

use yii\bootstrap4\Modal;
use yii\helpers\Html;

/** @var string $idPrefix */
/** @var array $logoutRoute */

Modal::begin([
    'id' => $idPrefix . '-confirmation',
    'title' => Html::encode(Yii::t('common', 'Log out of this account?')),
]);
?>
<?= Html::beginForm($logoutRoute, 'post', ['id' => $idPrefix . '-form', 'class' => 'text-right']) ?>
<?= Html::button(Yii::t('common', 'No'), ['class' => 'btn btn-secondary mr-2', 'data-dismiss' => 'modal']) ?>
<?= Html::submitButton(Yii::t('common', 'Yes'), ['class' => 'btn btn-primary']) ?>
<?= Html::endForm() ?>
<?php Modal::end(); ?>
