<?php

/* 
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
?>

<?php 
    $sessions = array('success','danger','warning','primary','info');
    foreach ($sessions as $key => $flashValue) {
        if(Yii::$app->session->hasFlash($flashValue)):
?>
            <div class="alert alert-<?=$flashValue?> alert-dismissible" role="alert">
                <?= Yii::$app->session->getFlash($flashValue) ?>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        <?php endif; ?>  
<?php } ?>