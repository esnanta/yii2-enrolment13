<?php
use yii\helpers\Html;
?>

<?php foreach($models as $model): ?>

    <!-- Article -->
    <article class="media g-mb-30">

        <div class="media-body">
            <h3 class="h6">
                <i class="fa fa-angle-right"></i>
                <?= Html::a(Html::encode($model->title), $model->url, ['class' => 'u-link-v5 g-color-gray-dark-v1 g-color-primary--hover']); ?>
            </h3>

        </div>
    </article>
    <!-- End Article -->
<?php endforeach; ?>
