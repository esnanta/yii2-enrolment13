<?php

use yii\helpers\Html;

/**
 * @var yii\web\View $this
 * @var backend\models\Page $model
 */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Pages', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>


<?php
    $model->content = $model->configureContentImage();
?>

<?php foreach (Yii::$app->session->getAllFlashes() as $message):; ?>
    <?php
        echo \kartik\widgets\Growl::widget([
            'body' => (!empty($message['message'])) ? Html::encode($message['message']) : 'Message Not Set!',
            'showSeparator' => true,
        ]);
    ?>
<?php endforeach; ?>   

<div class="row page-row">

    <header class="page-heading clearfix">
        <h1 class="heading-title pull-left"><?= $model->title;?></h1>
    </header>     
    
    
    <?= $model->content;?>

</div>
