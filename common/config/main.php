<?php
use dektrium\user\controllers\RegistrationController;
use \kartik\datecontrol\Module;
use yii\caching\FileCache;
use yii\db\Connection;

return [
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm' => '@vendor/npm-asset',
    ],

    'name'=>'Quiz-ISpring',
    'timeZone' => 'Asia/Bangkok',
    'language' => 'id-ID',
        
    'vendorPath' => dirname(dirname(__DIR__)) . '/vendor',
    
    'components' => [

        'db' => [
            'class' => Connection::class,
            'dsn' => 'mysql:host=localhost;dbname=zttrhcuc_psb',
            'username' => 'root',
            'password' => '',
            'charset' => 'utf8',
            'tablePrefix' => 'tx_',

            'enableSchemaCache' => true,
            'schemaCacheDuration' => 3600,
            'schemaCache' => 'cache',
            'enableQueryCache'=> true,
            'queryCacheDuration' => 3600,
        ],
        
        'authManager'  => [
            'class'        => 'dektrium\rbac\components\DbManager',
            'defaultRoles' => ['guest'],
        ],

        'cache' => [
            'class' => FileCache::class,
            //'class' => 'yii\caching\MemCache',
            //'useMemcached' => true,
        ],

        'urlManager' => [
            'class' => 'yii\web\UrlManager',
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'enableStrictParsing' => false,
            'rules' => [
                '<controller:\w+>/<id:\d+>' => '<controller>/view',
                '<controller:\w+>/<action:\w+>/<id:\d+>' => '<controller>/<action>',
                '<controller:\w+>/<action:\w+>' => '<controller>/<action>',
            ],
        ],

        /*
         * 'locale' => 'id-ID',
         */
        'formatter' => [
            'class' => 'yii\i18n\Formatter',
            'locale' => 'id-ID',
            //'dateFormat' => 'dd-MM-yyyy',
            'thousandSeparator' => '.',
            'decimalSeparator' => ',',
        ],

        //php yii message/extract @common/config/i18n.php
        'i18n' => [
            'translations' => [
                'app*' => [
                    'class' => 'yii\i18n\PhpMessageSource',
                    'sourceLanguage' => 'en-US',
                    'basePath' => '@common/messages',
                ],
            ],
        ],

        //REMOVE THIS IF WANT 2 SESSION
        //THEN UNCOMMENT BACKEND AND FRONTEND
        'user' => [
            'identityCookie' => [
                'name'     => '_allIdentityhere',
                'path'     => '/',
                'httpOnly' => true,
            ],
        ],
        'session' => [
            'name' => '_myALLSESSID',
            'cookieParams' => [
                'httpOnly' => true,
                'path'     => '/',
            ],
        ],

        //https://github.com/victor78/yii2-zipper
        'zipper' => [
            'class' => 'Victor78\Zipper\Zipper', //required
            'type' => 'zip', //or 'zip' (default), 'tar', 'tar.gz', 'tar.bz2'
            //'password' => 'password12345', //optional, only for 7zip type
        ],

        'authClientCollection' => [
            'class'   => \yii\authclient\Collection::class,
            'clients' => [
                'google' => [
                    'class'         => 'dektrium\user\clients\Google',
                    'clientId'      => '1077131366429-svrhth317br52lus9qhusod7k6s7qjk0.apps.googleusercontent.com',
                    'clientSecret'  => 't6--0Nrs26s6FEyO7XLM64Hz',
                    'returnUrl'     => 'https://www.escyber.com/main/site/index',
                ],
                
                'twitter' => [
                    'class'          => 'dektrium\user\clients\Twitter',
                    'consumerKey'    => '1l7aZo4X7cUgBrYTbnCXqu3Xn',
                    'consumerSecret' => 'lyD8j7Zilyf67YAD2jYSYNn9iniqyqS0EXVS95b82zJUKfeJWJ',
                    'returnUrl'     => 'https://www.escyber.com/main/site/index',
                    'attributeParams' => [
                        'include_email' => 'true'
                    ],
                ],                
                
            ],
        ],
        
        'mailer' => [
            'class' => 'yii\swiftmailer\Mailer',
            'viewPath' => '@app/mailer',
            'useFileTransport' => false,
            'transport' => [
                'class' => 'Swift_SmtpTransport',
                //'host' => 'smtp.gmail.com', // your host, here using fake email server (https://mailtrap.io/). You can use gmail: 'host' => 'smtp.gmail.com'
                'host' => 'mail.smanmba.sch.id', // your host, here using fake email server (https://mailtrap.io/). You can use gmail: 'host' => 'smtp.gmail.com'
                'username' => 'no-reply@smanmba.sch.id',
                'password' => 'noreply3a21',
                'encryption' => 'tls',
            ],
        ],
    ],
    
    'modules' => [

        'user' => [
            'class' => 'dektrium\user\Module',
            'enableUnconfirmedLogin' => false,
            'enablePasswordRecovery' => false,
            'enableRegistration' => false,
            'enableConfirmation' => false,
            'confirmWithin' => 21600,
            'cost' => 12,
            'admins' => ['admin'],
            // you will configure your module inside this file
            // or if need different configuration for frontend and backend you may
            // configure in needed configs
            'modelMap' => [
                'User' => 'common\models\UserDektrium',
            ],

            'controllerMap' => [
                'registration' => [
                    'class' => RegistrationController::class,
                    'on ' . RegistrationController::EVENT_AFTER_REGISTER => function ($e) {
                        Yii::$app->response->redirect(array('/user/security/login'))->send();
                        Yii::$app->end();
                    },
                    'class' => RegistrationController::class,
                    'on ' . RegistrationController::EVENT_AFTER_CONFIRM => function ($e) {
                        Yii::$app->response->redirect(array('/user/security/login'))->send();
                        Yii::$app->end();
                    },
                    'class' => RegistrationController::class,
                    'on ' . RegistrationController::EVENT_AFTER_RESEND => function ($e) {
                        Yii::$app->response->redirect(array('/user/security/login'))->send();
                        Yii::$app->end();
                    }    
                    
                ],                       
            ], 
                  
            //CHECK MAILER IN MAIN-LOCAL.PHP
            'mailer' => [
                'viewPath' => '@common/mail',
                'sender' => ['no-reply@smanmba.sch.id' => 'PSB SMAN MBA 2024/2025']
            ]
          
        ],       
            
        'rbac' => 'dektrium\rbac\RbacWebModule',

        //see https://github.com/warrence/yii2-kartikgii
        'gridview' => [
            'class' => '\kartik\grid\Module',
        ],
        
        //see https://github.com/warrence/yii2-kartikgii
        'datecontrol' =>  [
            'class' => '\kartik\datecontrol\Module',

            // format settings for displaying each date attribute (ICU format example)
            'displaySettings' => [
                Module::FORMAT_DATE => 'dd-MM-yyyy',
                Module::FORMAT_TIME => 'hh:mm:ss a',
                //Module::FORMAT_DATETIME => 'dd-MM-yyyy hh:mm:ss a', ex:24-04-2024 10:04:38 PM
                Module::FORMAT_DATETIME => 'dd-MM-yyyy hh:mm',
            ],

            // format settings for saving each date attribute (PHP format example)
            'saveSettings' => [
                Module::FORMAT_DATE => 'php:Y-m-d',
                Module::FORMAT_TIME => 'php:H:i:s',
                //Module::FORMAT_DATETIME => 'php:Y-m-d H:i:ss',
                Module::FORMAT_DATETIME => 'php:Y-m-d H:i:00',
            ],

            'ajaxConversion'=>false,

            // automatically use kartik\widgets for each of the above formats
            'autoWidget' => true,

            // default settings for each widget from kartik\widgets used when autoWidget is true
            'autoWidgetSettings' => [
                Module::FORMAT_DATE => ['type'=>2, 'pluginOptions'=>['autoclose'=>true]], // example
                Module::FORMAT_DATETIME => [], // setup if needed
                Module::FORMAT_TIME => [], // setup if needed
            ],
        ],
    ],    
];
