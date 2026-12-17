<?php

/**
 * @var yii\web\View $this
 * @var common\models\Occupation $model
 */

$this->title = Yii::t('backend', 'Create {modelClass}', ['modelClass' => Yii::t('backend', 'Occupation')]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('backend', 'Occupations'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="occupation-create">

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
