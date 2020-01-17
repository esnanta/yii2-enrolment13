<?php

/* @var $this yii\web\View */

use yii\helpers\Html;
use backend\models\Content;
use backend\models\Office;

use dosamigos\google\maps\LatLng;
use dosamigos\google\maps\services\DirectionsWayPoint;
use dosamigos\google\maps\services\TravelMode;
use dosamigos\google\maps\overlays\PolylineOptions;
use dosamigos\google\maps\services\DirectionsRenderer;
use dosamigos\google\maps\services\DirectionsService;
use dosamigos\google\maps\overlays\InfoWindow;
use dosamigos\google\maps\overlays\Marker;
use dosamigos\google\maps\Map;
use dosamigos\google\maps\services\DirectionsRequest;
use dosamigos\google\maps\overlays\Polygon;
use dosamigos\google\maps\layers\BicyclingLayer;
?>

<?php
    $office     = Office::findOne(1);
    $about      = Content::findOne(['token'=>Yii::$app->params['ContentToken_About']]);    
?>


<div class="page-wrapper">    
    
    <div class="page-content">
        <div class="row page-row">
            <div class="privacy-wrapper col-lg-8 col-md-7 col-12">
                <div class="page-row">
                    
                    <header class="page-heading clearfix">
                        <h1 class="heading-title pull-left"><?= $about->title;?></h1>
                    </header>                     
                    <?= $about->content;?>
                    
                </div>
            </div>
            <aside class="page-sidebar  col-lg-3 offset-lg-1 col-md-4 offset-md-1">
                <section class="widget has-divider">
                    <h3 class="title"><?= $office->title;?></h3>
                    <p><?= $office->description;?></p>
                </section><!--//widget-->   

                <section class="widget has-divider">
                    <h3 class="title">Alamat</h3>
                    <p class="adr">
                        <span class="adr-group">       
                            <span class="street-address"><?= $office->address;?></span>
                        </span>
                    </p>
                </section><!--//widget-->     

                <section class="widget">
                    <h3 class="title">All Enquiries</h3>
                    <p class="tel"><i class="fa fa-phone"></i><?= $office->phone_number;?></p>
                    <p class="email"><i class="fa fa-envelope"></i><?= $office->email;?></p>
                </section>   
            </aside><!--//page-sidebar-->            
        </div>
    </div>
    
</div>

<hr>

<!-- Google Map -->
<?php

    $coord = new LatLng(['lat' => $office->latitude, 'lng' => $office->longitude]);
    $map = new Map([
        'center' => $coord,
        'zoom' => '20%',
        'width'=>'100%'
    ]);

//    // lets use the directions renderer
    $destination    = new LatLng(['lat' => $office->latitude, 'lng' => $office->longitude]);
    $origin         = new LatLng(['lat' => 5.21979536, 'lng' => 97.05023756]);
    

//    // setup just one waypoint (Google allows a max of 8)
//    $waypoints = [
//        new DirectionsWayPoint(['location' => $santo_domingo])
//    ];
//
    $directionsRequest = new DirectionsRequest([
        'origin' => $origin,
        'destination' => $destination,
        'travelMode' => TravelMode::DRIVING
    ]);
//
//    // Lets configure the polyline that renders the direction
//    $polylineOptions = new PolylineOptions([
//        'strokeColor' => '#FFAA00',
//        'draggable' => true
//    ]);

    // Now the renderer
    $directionsRenderer = new DirectionsRenderer([
        'map' => $map->getName(),
        //'polylineOptions' => $polylineOptions
    ]);

    // Finally the directions service
    $directionsService = new DirectionsService([
        'directionsRenderer' => $directionsRenderer,
        'directionsRequest' => $directionsRequest
    ]);

    // Thats it, append the resulting script to the map
    $map->appendScript($directionsService->getJs());

    // Lets add a marker now
    $marker = new Marker([
        'position' => $origin,
        'title' => 'Start',
    ]);

    // Provide a shared InfoWindow to the marker
    $marker->attachInfoWindow(
        new InfoWindow([
            'content' => '<p>Arah Masuk</p>'
        ])
    );

    // Add marker to the map
    $map->addOverlay($marker);

//    // Now lets write a polygon
//    $coords = [
//        new LatLng(['lat' => 25.774252, 'lng' => -80.190262]),
//        new LatLng(['lat' => 18.466465, 'lng' => -66.118292]),
//        new LatLng(['lat' => 32.321384, 'lng' => -64.75737]),
//        new LatLng(['lat' => 25.774252, 'lng' => -80.190262])
//    ];
//
//    $polygon = new Polygon([
//        'paths' => $coords
//    ]);
//
//    // Add a shared info window
//    $polygon->attachInfoWindow(new InfoWindow([
//            'content' => '<p>This is my super cool Polygon</p>'
//        ]));
//
//    // Add it now to the map
//    $map->addOverlay($polygon);


    // Lets show the BicyclingLayer :)
    $bikeLayer = new BicyclingLayer(['map' => $map->getName()]);

    // Append its resulting script
    $map->appendScript($bikeLayer->getJs());

    // Display the map -finally :)
    echo $map->display();




?>
<!-- End Google Map -->

<br>