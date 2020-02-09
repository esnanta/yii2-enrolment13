<?php
use yii\helpers\Html;

use backend\models\Applicant;
use backend\models\ThemeDetail;
use backend\models\Blog;
use backend\models\Lookup;

/* @var $this yii\web\View */

$this->title = Yii::$app->name;

$cache                  = Yii::$app->cache; 
$cacheModel             = Yii::$app->params['Cache_Model'];

$contentCallAction  = ThemeDetail::getByToken('601');

$blogLatests = Blog::find()->limit(3)
    ->where([
        'publish_status' => Lookup::getId(Yii::$app->params['LookupToken_Publish'])])
    ->orderBy(['create_time'=>SORT_DESC])
    ->all();                        
                   
$blogPinned = Blog::find()
    ->where([
        'publish_status' => Lookup::getId(Yii::$app->params['LookupToken_Publish']),
        'pinned_status' => Lookup::getId(Yii::$app->params['LookupToken_YES'])])
    ->orderBy(['create_time'=>SORT_DESC])
    ->one();

$unset      = '#NA';

?>



<!--=== Search Block ===-->
<div class="search-block parallaxBg" style="margin-bottom: 0px">
    <div class="container">
        <div class="col-md-6 col-md-offset-3">
            <h1><span class="text-highlights text-highlights-blue">Pendaftaran Siswa Baru</span></h1>
            <h1><span class="text-highlights text-highlights-blue">SMAN Modal Bangsa Arun</span></h1>
            <h1><span class="text-highlights text-highlights-blue">Tahun Ajaran 2020/2021</span></h1>          
        </div>
    </div>
</div><!--/container-->
<!--=== End Search Block ===-->        
        
<!--=== Call To Action ===-->
<div class="call-action-v1 bg-color-light">
    <div class="container">
        <div class="call-action-v1-box">
            <div class="call-action-v1-in">
                <p><?= $contentCallAction->content;?></p>
            </div>
            <div class="call-action-v1-in inner-btn page-scroll">
                <?= str_replace('user/', '', Html::a('Informasi', ['blog/index'], ['class' => 'btn-u btn-brd btn-brd-hover btn-u-dark btn-u-block'])) ?>
            </div>
        </div>
    </div>
</div>
<!--=== End Call To Action ===-->

<!--=== Content Part ===-->
<div class="container content-sm" style="padding-top:10px">
    <!-- Top Categories -->
    <div class="headline"><h2>Beranda</h2></div>
    <div class="row category margin-bottom-20">
        <!-- Info Blocks -->
        <div class="col-md-7 col-sm-6">
            <h4><?= (empty($blogPinned)) ? 'No Pinned Post' : Html::a($blogPinned->title, $blogPinned->getUrl()).' '.$blogPinned->getLabel(); ?></h4>
            <div class="row">
                <div class="col-sm-4">
                    
                <?php 
                
                    if(!empty($blogPinned)){
                        $src = str_replace('frontend', 'backend', $blogPinned->getCover($blogPinned->content));
                        //,'style'=>'width:230px;height:145px'
                        echo Html::img($src, ['class'=>'img-responsive margin-bottom-20']);
                    }
                ?>
                </div>
                <div class="col-sm-8">
                    <p>
                        <?= (empty($blogPinned)) ? 'No Pinned Post' : strip_tags($blogPinned->readMore(400));?>
                        <br>
                        <?= (empty($blogPinned)) ? 'No Pinned Post' : Html::a('<i class="fa fa-angle-double-right"></i> read more', $blogPinned->getUrl());?>
                        
                    </p>

                </div>
            </div>                     
            
        </div>
        <!-- End Info Blocks -->

        <!-- Begin Section-Block -->
        <div class="col-md-5 col-sm-12">
            <div class="section-block" style="padding:0px">
                <div class="text-left">
                    
                    <!-- Tab v2 -->
                    <div class="tab-v2">
                        <ul class="nav nav-tabs">
                            <li class="active"><a href="#home-1" data-toggle="tab">
                                    <span class="label label-info"><i class="fa fa-user"></i> <?= (Yii::$app->user->getIsGuest()) ? 'Login/Sign Up':'Login as '.Yii::$app->user->identity->username;?></span>
                                </a>
                            </li>
                            <li><a href="#profile-1" data-toggle="tab">
                                    <span class="label label-danger"><i class="fa fa-question-circle"></i> Baca Saya</span>
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content">
                            <div class="tab-pane fade in active" id="home-1">
                                
                                
                                <?php
                                    if(Yii::$app->user->getIsGuest()){
                                ?>                    
                                        <h2 class="text-center">Pendaftaran Online</h2>

                                        <hr class="devider devider-dotted">
                                        <p class="text-center">
                                            Klik Login jika sudah punya akun.
                                        </p>                                        
                                        <div class="row">
                                            <div class="col-md-4 col-md-offset-4 col-sm-6 col-sm-offset-3"><?= Html::a('<i class="fa fa-lock"></i> Login', ['user/security/login'], ['class' => 'btn btn-success btn-block rounded']); ?></div>
                                        </div>
                                        <hr class="devider devider-dotted">
                                        <p class="text-center">
                                            Atau klik Sign Up untuk membuat akun jika belum punya 
                                        </p>
                                        <div class="row">
                                            <div class="col-md-4 col-md-offset-4 col-sm-6 col-sm-offset-3"><?= Html::a('<i class="fa fa-user"></i> Sign Up', ['user/registration/register'], ['class' => 'btn btn-primary btn-block rounded']); ?></div>                              
                                        </div>                                        
                                <?php
                                    }
                                    elseif(Yii::$app->user->identity->isAdmin==true){
                                        echo '<h2 class="text-center">Welcome Admin</h2>';
                                    }
                                    else{
                                        $applicant = Applicant::find()->where(['user_id'=>Yii::$app->user->identity->id])->one();
                                ?>
                                        <h2 class="text-center">Selamat Datang</h2>
                                        <p class="text-center">
                                            Anda berhasil Login. Lengkapi data diri di halaman 
                                            <?= str_replace('user/', '', Html::a('PSB', ['applicant/summary', 'title'=>Yii::$app->user->identity->username], ['class' => ''])) ?>
                                        </p>

                                        <table class="table table-striped">
                                            <tbody>
                                                <tr>
                                                    <td>Username</td>
                                                    <td>:</td>
                                                    <td><?=$applicant->user->username;?></td>
                                                </tr>
                                                <tr>
                                                    <td>Email</td>
                                                    <td>:</td>
                                                    <td><?=$applicant->user->email;?></td>
                                                </tr>                                            
                                            </tbody>
                                        </table>                       
                                <?php
                                    }
                                ?> 
                            </div>
                            <div class="tab-pane fade in" id="profile-1">
                                <h2 class="text-center">Langkah Pendaftaran</h2>
                                <ul class="timeline-v2 timeline-me">
                                    <li>
                                        <time datetime="" class="cbp_tmtime"><span>(1)</span></time>
                                        <i class="cbp_tmicon rounded-x hidden-xs"></i>
                                        <div class="cbp_tmlabel">
                                            <h2>Buat Akun</h2>
                                            <p>Klik Sign Up, kemudian isi email dan password. Email yang diisi harus email yang aktif.</p>
                                        </div>
                                    </li>
                                    <li>
                                        <time datetime="" class="cbp_tmtime"><span>(2)</span></time>
                                        <i class="cbp_tmicon rounded-x hidden-xs"></i>
                                        <div class="cbp_tmlabel">
                                            <h2>Verifikasi Email</h2>
                                            <p>Setelah langkah pertama, sistem akan mengirim link untuk mengaktifkan akun. 
                                                Buka email yang diisikan, kemudian klik link yang dikirim.
                                            </p>
                                        </div>
                                    </li>
                                    <li>
                                        <time datetime="" class="cbp_tmtime"><span>(3)</span></time>
                                        <i class="cbp_tmicon rounded-x hidden-xs"></i>
                                        <div class="cbp_tmlabel">
                                            <h2>Login</h2>
                                            <p>Jika langkah kedua telah dilakukan, maka akun sudah aktif. Silahkan Login.</p>
                                        </div>
                                    </li>
                                    <li>
                                        <time datetime="" class="cbp_tmtime"><span>(4)</span></time>
                                        <i class="cbp_tmicon rounded-x hidden-xs"></i>
                                        <div class="cbp_tmlabel">
                                            <h2>Kendala</h2>
                                            <p>Hubungi narahubung informasi untuk pertanyaan seputar PSB.</p>
                                            <p>Hubungi narahubung web admin untuk kendala sistem pendaftaran.</p>
                                        </div>
                                    </li>                                    
                                </ul>                                
                            </div>

                        </div>
                    </div>
                    <!-- End Tab v2 -->                    

                </div>
            </div>
        </div>
    </div>
    <!-- End Section-Block -->
 
    <!-- Recent Works -->
    <div class="headline"><h2>Informasi</h2></div>
    <!-- Service Blocks -->
    <div class="row margin-bottom-30">

        <?php
            foreach ($blogLatests as $i => $blogInfoModel) {
                if($i < 3){
                    $imageLastest   = (empty($blogInfoModel->author_id)) ? $blogInfoModel->getDefaultAuthorImage() : $blogInfoModel->author->getImageUrl();
                    $authorLatest   = str_replace('frontend', 'backend', $imageLastest);             
        ?>

                    <div class="col-md-4">
                        <div class="service">
                            <?= Html::img($authorLatest, ['class'=>'rounded-x img-bordered','style'=>'float:left;width:60px;height:60px'],['alt' => 'alt image']);?>
                            <div class="desc">
                                <h4><?=Html::a($blogInfoModel->title, $blogInfoModel->getUrl());?></h4>
                                <p><?= strip_tags($blogInfoModel->readMore()).' '.$blogInfoModel->getLabel();?></p>
                                <p>
                                    <span style="float:left"><small><i class="fa fa-calendar"></i> <?= Yii::$app->formatter->format($blogInfoModel->create_time, 'date');?></small></span>
                                    <span style="float:right"><?= Html::a('<i class="fa fa-angle-double-right"></i> read more', $blogInfoModel->getUrl());?></span>
                                </p>
                            </div>
                        </div>
                    </div>            

        <?php            
                }
            }
        ?>


    </div>
    <!-- End Service Blokcs -->
    <!-- End Recent Works -->       
    
</div>
