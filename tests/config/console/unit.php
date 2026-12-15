<?php

/**
 * Application configuration for console unit tests.
 */
return yii\helpers\ArrayHelper::merge(
    require(dirname(__DIR__) . '/common/unit.php'),
    require(dirname(__DIR__) . '/console.php'),
    [
        'components' => [
            'user' => [
                'class' => yii\web\User::class,
                'identityClass' => common\models\User::class,
                'enableSession' => false,
            ],
        ],
    ]
);
