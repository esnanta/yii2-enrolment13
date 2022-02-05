<?php
return [
    'components' => [
        'db' => [
            'class' => 'yii\db\Connection',
//            'dsn' => 'mysql:host=localhost;dbname=yii2-enrolment13',
            'dsn' => 'mysql:host=localhost;dbname=zttrhcuc_psb',
            'username' => 'root',
            'password' => '',
            'charset' => 'utf8',
            'tablePrefix' => 'tx_',
            
            'enableSchemaCache' => false,
            
            // Duration of schema cache.
            'schemaCacheDuration' => 3600,

            // Name of the cache component used to store schema information
            'schemaCache' => 'cache',            
        ],
        
        'authManager'  => [
            'class'        => 'dektrium\rbac\components\DbManager',
            'defaultRoles' => ['guest'],
        ],     
        
        'authClientCollection' => [
            'class'   => \yii\authclient\Collection::className(),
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
        
//        'mailer' => [
//            'class' => 'yii\swiftmailer\Mailer',
//            'viewPath' => '@common/mail',
//            // send all mails to a file by default. You have to set
//            // 'useFileTransport' to false and configure a transport
//            // for the mailer to send real emails.
//            'useFileTransport' => true,
//            ],
        
//CHECK MAILER IN MAIN.PHP
        'mailer' => [
            'class' => 'yii\swiftmailer\Mailer',
            'viewPath' => '@app/mailer',
            'useFileTransport' => false,
            'transport' => [
                'class' => 'Swift_SmtpTransport',
                //'host' => 'smtp.gmail.com', // your host, here using fake email server (https://mailtrap.io/). You can use gmail: 'host' => 'smtp.gmail.com'
                'host' => 'mawar.ardetamedia.net', // your host, here using fake email server (https://mailtrap.io/). You can use gmail: 'host' => 'smtp.gmail.com'
                'username' => 'no-reply@smanmba.sch.id',
                'password' => 'noreply3a21',
                'port' => '587',
                'encryption' => 'tls',
                'streamOptions' => [
                    'tls' => [
                        'allow_self_signed' => true,
                        'verify_peer' => false,
                        'verify_peer_name' => false,
                    ],
                ]
            ],
        ],          
        
    ],

];
