<?php
return [
    'id' => 'frontend',
    'basePath' => dirname(__DIR__),
    'layout' => '@frontend/views/layouts/enrolment.php',
    'on beforeAction' => [frontend\models\RegistrationNavigation::class, 'prepare'],
    'components' => [
        'urlManager' => require(__DIR__ . '/_urlManager.php'),
        'cache' => require(__DIR__ . '/_cache.php'),
    ],
];
