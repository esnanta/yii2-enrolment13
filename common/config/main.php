<?php
return [
    
    //Yii::$app->name
    'name' => 'TESTING',
        
    'vendorPath' => dirname(dirname(__DIR__)) . '/vendor',
    
    'timeZone' => 'Asia/Jakarta',
    
    'components' => [
        
        //REMOVE THIS IF WANT 2 SESSION
        //THEN UNCOMMENT BACKEND AND FRONTEND
//        'user' => [
//            'identityCookie' => [
//                'name'     => '_allIdentity',
//                'path'     => '/',
//                'httpOnly' => true,
//            ],
//        ],
//        'session' => [
//            'name' => 'ALLSESSID',
//            'cookieParams' => [
//                'httpOnly' => true,
//                'path'     => '/',
//            ],
//        ],          
        
        'cache' => [
            'class' => 'yii\caching\FileCache',
        ],
        
        'authManager' => [
            'class' => 'yii\rbac\DbManager',
            'defaultRoles' => ['guest'], // your define roles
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
        
        'assetManager' => [
            'bundles' => [
                'dosamigos\google\maps\MapAsset' => [
                    'options' => [
                        'key' => 'AIzaSyAZNe15CKz-4N6xZIwAEsZD8i03FFBVy08',
                        'language' => 'id',
                        'version' => '3.1.18'
                    ]
                ]
            ]
        ],        
        
        'formatter' => [
            'class' => 'yii\i18n\Formatter',
            'locale' => 'en-US', 
            'thousandSeparator' => ',',
            'decimalSeparator' => '.',              
        ],          
       
    ],
    
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm'   => '@vendor/npm-asset',
    ],    
    

    'modules' => [
        
        'user' => [
            'class' => 'dektrium\user\Module',
            'enableUnconfirmedLogin' => false,
            'enablePasswordRecovery' => true,
            'enableRegistration' => true,
            'confirmWithin' => 21600,
            'cost' => 12,
            'admins' => ['admin'],            
            // you will configure your module inside this file
            // or if need different configuration for frontend and backend you may
            // configure in needed configs      
            'modelMap' => [
                'User' => 'common\models\User',
            ],     
            'controllerMap' => [
                'registration' => [
                    'class' => \dektrium\user\controllers\RegistrationController::className(),
                    'on ' . \dektrium\user\controllers\RegistrationController::EVENT_AFTER_REGISTER => function ($e) {
                        Yii::$app->response->redirect(array('/user/security/login'))->send();
                        Yii::$app->end();
                    },
                    'class' => \dektrium\user\controllers\RegistrationController::className(),
                    'on ' . \dektrium\user\controllers\RegistrationController::EVENT_AFTER_CONFIRM => function ($e) {
                        Yii::$app->response->redirect(array('/user/security/login'))->send();
                        Yii::$app->end();
                    },
                    'class' => \dektrium\user\controllers\RegistrationController::className(),
                    'on ' . \dektrium\user\controllers\RegistrationController::EVENT_AFTER_RESEND => function ($e) {
                        Yii::$app->response->redirect(array('/user/security/login'))->send();
                        Yii::$app->end();
                    }    
                    
                ],                       
            ], 
                  
            //CHECK MAILER IN MAIN-LOCAL.PHP
            'mailer' => [
                'viewPath' => '@common/mail',
                'sender' => ['no-reply@smanmba.sch.id' => 'PSB SMAN Modal Bangsa Arun']
            ]
          
        ],       
            
        'rbac' => 'dektrium\rbac\RbacWebModule',

        //see https://github.com/warrence/yii2-kartikgii
        'gridview' => [
            'class' => '\kartik\grid\Module',
        ],
        
        //see https://github.com/warrence/yii2-kartikgii
        'datecontrol' =>  [
            'class' => 'kartik\datecontrol\Module',

            // format settings for displaying each date attribute (ICU format example)
            'displaySettings' => [
                kartik\datecontrol\Module::FORMAT_DATE => 'dd-MM-yyyy',
                kartik\datecontrol\Module::FORMAT_TIME => 'HH:mm:ss a',
                kartik\datecontrol\Module::FORMAT_DATETIME => 'dd-MM-yyyy HH:mm:ss a', 
            ],

            // format settings for saving each date attribute (PHP format example)
            'saveSettings' => [
                kartik\datecontrol\Module::FORMAT_DATE => 'php:U', // saves as unix timestamp
                kartik\datecontrol\Module::FORMAT_TIME => 'php:H:i:s',
                kartik\datecontrol\Module::FORMAT_DATETIME => 'php:Y-m-d H:i:s',
            ],

            // set your display timezone
            'displayTimezone' => 'Asia/Jakarta',

            // set your timezone for date saved to db
            'saveTimezone' => 'Asia/Jakarta',

            // automatically use kartik\widgets for each of the above formats
            'autoWidget' => true,

            // use ajax conversion for processing dates from display format to save format.
            'ajaxConversion' => false,

            // default settings for each widget from kartik\widgets used when autoWidget is true
            'autoWidgetSettings' => [
                kartik\datecontrol\Module::FORMAT_DATE => ['type'=>1, 'pluginOptions'=>['autoclose'=>true]], // example
                kartik\datecontrol\Module::FORMAT_DATETIME => [], // setup if needed
                kartik\datecontrol\Module::FORMAT_TIME => [], // setup if needed
            ],
            
            'widgetSettings' => [
                kartik\datecontrol\Module::FORMAT_DATE => [
                    'class' => 'yii\jui\DatePicker', // example
                    
                    'options' => [
                        'dateFormat' => 'php:d-M-Y',
                        'options' => ['class' => 'form-control'],
                        'todayHighlight' => true,
                    ]
                ],
            ]
        ],
        
        // If you use tree table
        // see settings on http://demos.krajee.com/tree-manager#module
        'treemanager' =>  [
            'class' => '\kartik\tree\Module',
        ],
        
        //http://demos.krajee.com/social#installation
        'social' => [
            // the module class
            'class' => 'kartik\social\Module',
            // the global settings for the Disqus widget
            'disqus' => [
                'settings' => ['shortname' => 'warta-smanmba'] // default settings
            ],
            // the global settings for the Facebook plugins widget
            'facebook' => [
                'appId' => 'FACEBOOK_APP_ID',
                'secret' => 'FACEBOOK_APP_SECRET',
            ],
            // the global settings for the Google+ Plugins widget
            'google' => [
                'clientId' => 'GOOGLE_API_CLIENT_ID',
                'pageId' => 'GOOGLE_PLUS_PAGE_ID',//GOOGLE_PLUS_PAGE_ID
                'profileId' => 'GOOGLE_PLUS_PROFILE_ID',//GOOGLE_PLUS_PROFILE_ID
            ],
            // the global settings for the Google Analytics plugin widget
            'googleAnalytics' => [
                'id' => 'TRACKING_ID',
                'domain' => 'TRACKING_DOMAIN',
            ],
            // the global settings for the Twitter plugin widget
            'twitter' => [
                'screenName' => 'TWITTER_SCREEN_NAME'
            ],
            // the global settings for the GitHub plugin widget
            'github' => [
                'settings' => ['user' => 'GITHUB_USER', 'repo' => 'GITHUB_REPO']
            ],
        ],        
        
        
    ],    
];
