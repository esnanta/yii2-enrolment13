<?php

namespace frontend\assets;

use yii\web\AssetBundle;

/**
 * Main frontend application asset bundle.
 */
class LawyerAsset extends AssetBundle {

    public $basePath = '@webroot/themes/lawyer';
    public $baseUrl = '@web/themes/lawyer';
    
    public $css = [
        '//fonts.googleapis.com/css?family=Open+Sans:300,400,600,700',
        '//use.fontawesome.com/releases/v5.3.1/css/all.css',
        
        //CSS Global Compulsory
        'vendor/bootstrap/bootstrap.min.css',
        'vendor/icon-line/css/simple-line-icons.css',
        'vendor/icon-awesome/css/font-awesome.min.css',
        'vendor/icon-hs/style.css',
        
        'vendor/icon-line-pro/style.css',
        
        //CSS Implementing Plugins
        'vendor/hamburgers/hamburgers.min.css',
        'vendor/slick-carousel/slick/slick.css',
        
        //Revolution Slider
        'vendor/revolution-slider/revolution/fonts/pe-icon-7-stroke/css/pe-icon-7-stroke.css',
        'vendor/revolution-slider/revolution/css/settings.css',
        'vendor/revolution-slider/revolution/css/layers.css',
        'vendor/revolution-slider/revolution/css/navigation.css',
        
        //CSS Global Icons
        'vendor/animate.css',
        'vendor/malihu-scrollbar/jquery.mCustomScrollbar.min.css',
        
        //CSS Unify
        //'css/unify-core.css',
        //'css/unify-components.css',
        //'css/unify-globals.css',

        //CSS Template
        'css/styles.op-lawyer.css',
        
        //CSS Customization
        //NOT EXIST
        'css/custom.css'
    ];

    public $js = [
        
        //JS Global Compulsory
        'vendor/jquery-migrate/jquery-migrate.min.js',
        'vendor/popper.js/popper.min.js',
        
        //SEE https://getbootstrap.com/docs/4.6/getting-started/introduction/
        //jquery buat tidak jalan tampilan awal
        //'https://code.jquery.com/jquery-3.5.1.slim.min.js',
        'https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js',
        //END SEE
        
        //kalau aktiv, edit form gak jalan
        //'vendor/jquery/jquery.min.js',

        //kalau aktiv, tanggal form gak jalan
        //'vendor/bootstrap/bootstrap.min.js',
        
        
        //JS Implementing Plugins
        'vendor/appear.js',
        'vendor/slick-carousel/slick/slick.js',
        'vendor/gmaps/gmaps.min.js',
        'vendor/masonry/dist/masonry.pkgd.min.js',
        'vendor/imagesloaded/imagesloaded.pkgd.min.js',
        'vendor/malihu-scrollbar/jquery.mCustomScrollbar.concat.min.js',
        'vendor/jquery.countdown.min.js',
        
        //JS Revolution Slider
        'vendor/revolution-slider/revolution/js/jquery.themepunch.tools.min.js',
        'vendor/revolution-slider/revolution/js/jquery.themepunch.revolution.min.js',
        'vendor/revolution-slider/revolution-addons/slicey/js/revolution.addon.slicey.min.js',
        'vendor/revolution-slider/revolution/js/extensions/revolution.extension.actions.min.js',
        'vendor/revolution-slider/revolution/js/extensions/revolution.extension.carousel.min.js',
        'vendor/revolution-slider/revolution/js/extensions/revolution.extension.kenburn.min.js',
        'vendor/revolution-slider/revolution/js/extensions/revolution.extension.layeranimation.min.js',
        'vendor/revolution-slider/revolution/js/extensions/revolution.extension.migration.min.js',
        'vendor/revolution-slider/revolution/js/extensions/revolution.extension.parallax.min.js',
        'vendor/revolution-slider/revolution/js/extensions/revolution.extension.slideanims.min.js',

        //JS Unify
        'js/hs.core.js',
        'js/components/hs.header.js',
        'js/helpers/hs.hamburgers.js',
        'js/components/hs.scroll-nav.js',
        'js/components/hs.carousel.js',
        'js/components/gmap/hs.map.js',
        'js/components/hs.go-to.js',
    
        'js/components/hs.tabs.js',
        'js/components/hs.sticky-block.js',
        
        'js/components/hs.counter.js',
        'js/components/hs.progress-bar.js',
        'js/components/hs.rating.js',
        'js/components/hs.scrollbar.js',
        'js/components/hs.countdown.js',
        
        
        //JS Customization
        'js/custom.js'
    ];
    
    public $depends = [
        //WAJIB YA, KALAU GA DATA-METHOD POST GA JALAN
        'yii\web\YiiAsset',
        
        //'yii\bootstrap\BootstrapAsset',
        'yii\bootstrap4\BootstrapAsset'
    ];

}
