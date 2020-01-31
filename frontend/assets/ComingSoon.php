<?php

namespace frontend\assets;

use yii\web\AssetBundle;

/**
 * Main frontend application asset bundle.
 */
class ComingSoon extends AssetBundle
{
    public $basePath = '@webroot/themes/comingsoon/assets';
    public $baseUrl = '@web/themes/comingsoon/assets';
    
    public $css = [
        
        'https://fonts.googleapis.com/css?family=Open+Sans:400,300,600&amp;subset=cyrillic,latin',
        
        //CSS Global Compulsory
        'vendor/bootstrap/bootstrap.min.css',        
        
        //CSS Unify
        'css/unify-core.css',
        'css/unify-components.css',
        'css/unify-globals.css',

        //CSS Customization
        'css/custom.css',
    ];
    


    public $js = [
        
        // JS Global Compulsory
        'vendor/jquery/jquery.min.js',
        'vendor/jquery-migrate/jquery-migrate.min.js',
        'vendor/popper.js/popper.min.js',
        'vendor/bootstrap/bootstrap.min.js',
        
        // JS Implementing Plugins
        'vendor/appear.js',
        'vendor/jquery.countdown.min.js',
        
        // JS Unify
        'js/hs.core.js',
        'js/components/hs.countdown.js',

        // JS Unify
        'js/custom.js',

    ];
    public $depends = [
        'yii\web\YiiAsset',
        //'yii\bootstrap\BootstrapAsset',
    ];
}
