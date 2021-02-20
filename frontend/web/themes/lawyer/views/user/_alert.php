<?php

/*
 * This file is part of the Dektrium project.
 *
 * (c) Dektrium project <http://github.com/dektrium>
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

/**
 * @var dektrium\user\Module $module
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
