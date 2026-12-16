<?php

use yii\bootstrap4\BootstrapAsset;
use yii\helpers\Html;
use yii\web\View;

BootstrapAsset::register($this);
$this->registerCss(<<<CSS
    .registration-print { max-width: 900px; color: #162940; }
    .registration-print-sheet { overflow-wrap: anywhere; }
    .registration-print-header { border-bottom: 2px solid #274668; }
    .registration-print-label { font-size: .875rem; color: #47617b; }
    .registration-print-number { font-size: 1.5rem; letter-spacing: .035em; }
    .registration-print-photo { width: 31mm; height: 31mm; object-fit: cover; }
    .registration-print-details > div { padding: .4rem .875rem; }
    .registration-print-details dd { margin-bottom: 0; }
    .registration-print-signature { min-height: 15mm; }
    @media screen {
        body { background: #edf2f7; }
        .registration-print-sheet { box-shadow: 0 .5rem 1.5rem rgba(22, 41, 64, .08); }
    }
    @media print {
        @page { size: A4; margin: 12mm; }
        .registration-print { max-width: none; padding: 0 !important; }
        .registration-print-sheet { border: 0 !important; padding: 0 !important; }
        .registration-print h2 { break-after: avoid; page-break-after: avoid; }
        .registration-print-keep, .registration-print tr { break-inside: avoid; }
        .registration-print thead { display: table-header-group; }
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
