<?php
$params = array_merge(
    require (__DIR__ . '/../../common/config/params.php'),
    require (__DIR__ . '/../../common/config/params-local.php'),
    require (__DIR__ . '/params.php'),
    require (__DIR__ . '/params-local.php')
);

return [
    'id' => 'app-frontend',
    'basePath' => dirname(__DIR__),
    'controllerNamespace' => 'frontend\controllers',

//    'bootstrap' => ['log'],

    'modules' => [
//        'user' => [
//            // following line will restrict access to admin controller from frontend application
//            'as frontend' => 'dektrium\user\filters\FrontendFilter',
//        ],
    ],

    'components' => [
        
//PINDAH KE COMMON MAIN.PHP 
//SUPAYA JADI SINGLE LOGIN  
        'request' => [
            'class' => 'common\components\Request',
            'web' => '/frontend/web',
        ],

        'user' => [
            'identityCookie' => [
                'name' => '_frontendIdentity',
                'path' => '/',
                'httpOnly' => true,
            ],
        ],
        'session' => [
            'name' => 'FRONTENDSESSID',
            'cookieParams' => [
                'httpOnly' => true,
                'path' => '/',
            ],
        ],
//END PINDAH
        
        
//        'user' => [
        //            'identityClass' => 'common\models\User',
        //            'enableAutoLogin' => true,
        //        ],

        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => 'yii\log\FileTarget',
                    'levels' => ['error','warning'],
                ],
            ],
        ],

        'errorHandler' => [
            'errorAction' => 'site/error',
        ],

        'view' => [
            'theme' => [

/*//////////////////////////////////////////////////////////////////////////////
EDIT JUGA THEME PARAM-LOCAL COMMON
 *///////////////////////////////////////////////////////////////////////////////

//                'pathMap' => [
//                                    '@app/views' => '@app/web/themes/home8/views',
//                                    '@dektrium/user/views' => '@app/web/themes/home8/views/user'
//                                ],
//                                'basePath' => '@app/web/themes/home8',
//                                'baseUrl' => '@web/web/themes/home8',
                
//                'pathMap' =>    [
//                                    '@app/views' => '@app/web/themes/comingsoon/views',
//                                    '@dektrium/user/views' => '@app/web/themes/comingsoon/views/user'
//                                ],
//                                'basePath' => '@app/web/themes/comingsoon',
//                                'baseUrl' => '@web/web/themes/comingsoon',      
                
                'pathMap' => [
                    '@app/views' => '@app/web/themes/lawyer/views',
                    '@dektrium/user/views' => '@app/web/themes/lawyer/views/user'
                ],
                'basePath' => '@app/web/themes/lawyer',
                'baseUrl' => '@web/web/themes/lawyer',   
            ],
        ],

    ],
    'params' => $params,
];
