<?php
return [
    'id' => 'frontend',
    'basePath' => dirname(__DIR__),
    'layout' => '@frontend/views/layouts/enrolment.php',
    'components' => [
        'urlManager' => require(__DIR__ . '/_urlManager.php'),
        'cache' => require(__DIR__ . '/_cache.php'),
    ],
];
