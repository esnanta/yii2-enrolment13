<?php

use yii\bootstrap4\BootstrapAsset;
use yii\helpers\Html;
use yii\web\View;

BootstrapAsset::register($this);
$this->registerCss(<<<CSS
    .registration-print { max-width: 900px; }
    .registration-print-photo { width: 32mm; height: 32mm; object-fit: cover; }
    .registration-print-signature { min-height: 20mm; }
    @media print {
        @page { size: A4; margin: 12mm; }
        .registration-print { max-width: none; padding: 0 !important; }
        .registration-print h2 { break-after: avoid; }
        .registration-print-keep, .registration-print tr { break-inside: avoid; }
    }
    CSS);
$this->registerJs(
    "document.getElementById('registration-print-button').addEventListener('click', () => window.print());",
    View::POS_END
);
?>
<?php $this->beginPage() ?>
<!DOCTYPE html>
<html lang="<?= Html::encode(Yii::$app->language) ?>">
<head>
    <meta charset="<?= Html::encode(Yii::$app->charset) ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= Html::encode($this->title) ?></title>
    <?php $this->head() ?>
</head>
<body>
<?php $this->beginBody() ?>
<main class="registration-print container px-3 py-4">
    <?= $content ?>
</main>
<?php $this->endBody() ?>
</body>
</html>
<?php $this->endPage() ?>
