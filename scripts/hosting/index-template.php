<?php

use yii\helpers\ArrayHelper;
use yii\web\Application;

$name = '__HOSTING_APP__';
$root = dirname(__DIR__, __HOSTING_DEPTH__) . '/repositories/__HOSTING_REPOSITORY__';
require $root . '/vendor/autoload.php';
require $root . '/common/env.php';
require $root . '/vendor/yiisoft/yii2/Yii.php';
require $root . '/common/config/bootstrap.php';

if ($name === 'storage') {
    $config = require $root . '/storage/config/base.php';
} else {
    require $root . "/$name/config/bootstrap.php";
    $config = ArrayHelper::merge(
        require $root . '/common/config/base.php',
        require $root . '/common/config/web.php',
        require $root . "/$name/config/base.php",
        require $root . "/$name/config/web.php"
    );
}

$baseUrl = (string) env(strtoupper($name) . '_BASE_URL');
$config['aliases']['@webroot'] = __DIR__;
$config['aliases']['@web'] = $baseUrl;
$config['components']['request']['baseUrl'] = $baseUrl;
$config['components']['request']['scriptUrl'] = $baseUrl . '/index.php';

(new Application($config))->run();
