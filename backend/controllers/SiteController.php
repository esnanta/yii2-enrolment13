<?php
namespace backend\controllers;

use common\models\Applicant;
use common\models\AuthAssignment;
use common\models\Event;
use common\models\EventChart;
use common\models\form\LoginForm;
use common\models\Profile;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\Controller;

/**
 * Site controller
 */
class SiteController extends Controller
{
    
   
    
    private $dateList = [];  
    
    
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'rules' => [
                    [
                        'actions' => ['login', 'error'],
                        'allow' => true,
                    ],
                    [
                        'actions' => ['logout', 'index','chart','message','flush','summary'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'logout' => ['post'],
                    'flush' => ['post'],
                ],
            ],
        ];
    }

    /**
     * @inheritdoc
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
        ];
    }

    public function actionMessage()
    {
        return $this->render('message');
    }         
    
    public function actionIndex()
    {
        
        $profile        = Profile::find()->where(['user_id' => Yii::$app->user->id])->one();

        $profileId      = (!empty($profile) ? $profile->user_id : '#' );  
        $profileName    = (!empty($profile) ? $profile->name : 'Guest' );
        $profileImage   = (!empty($profile) ? $profile->getImageUrl() : Yii::$app->urlManager->baseUrl.'/images/no_image.jpg' );              
        $authAssignments = AuthAssignment::find()->where(['user_id'=>Yii::$app->user->id])->all();
        
        $model          = new EventChart;
        $event          = Event::find()->where(['is_active'=>Event::IS_ACTIVE_ENABLED])->one();
        $model->id      = $event->id;
        $eventList      = ArrayHelper::map(Event::find()
                            ->orderBy(['created_at'=>SORT_DESC])
                            ->asArray()->all(), 'id','title');
        
        
        if ($model->load(Yii::$app->request->post())) {
            $event = Event::find()->where(['id'=>$model->id])->one();
        }

        $dateStart      = strtotime("-1 day", $event->date_start);
        $tmpDaysDiff    = round(($event->date_end - $event->date_start) / (60 * 60 * 24));
        
        //TAMBAH 1 HARI TERAKHIR
        $daysDiff = $tmpDaysDiff+1;
        
        $this->dateList[]   = date('d-m', $dateStart) ;
        $yearMonth          = date('Y-m', $dateStart);
        $day                = date('d', $dateStart);
        
        $datasetDaily[]     = Applicant::countDaily($yearMonth,$day);
        $datasetFinal[]     = Applicant::countFinal($yearMonth,$day);
        
        for($i=0;$i<$daysDiff;$i++){
            $this->dateList[]   = date('d-m', strtotime("+1 day", $dateStart));
            
            $yearMonth          = date('Y-m', strtotime("+1 day", $dateStart));
            $day                = date('d', strtotime("+1 day", $dateStart));
            
            $datasetDaily[]     = Applicant::countDaily($yearMonth,$day);
            $datasetFinal[]     = Applicant::countFinal($yearMonth,$day);
            
            $dateStart          = strtotime("+1 day", $dateStart);
        }

        $countMale = Applicant::countGender(Applicant::GENDER_STATUS_MALE,$event->id);
        $countFemale = Applicant::countGender(Applicant::GENDER_STATUS_FEMALE,$event->id);
        
        
        return $this->render('index',[
            'profile'           => $profile,
            'profileId'         => $profileId,
            'profileName'       => $profileName,
            'profileImage'      => $profileImage,
            'authAssignments'   => $authAssignments,
            'model'=>$model,
            'event'             => $event,
            'eventList'         => $eventList,
            
            'dateList'          => $this->dateList,
            
            'datasetDaily'      => $datasetDaily,
            'datasetFinal'      => $datasetFinal,
            'countMale'         => $countMale,
            'countFemale'       => $countFemale,
            
            
        ]);
    }


    public function actionChart()
    {
        return $this->render('chart');
    }    
    
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        } else {
            return $this->render('login', [
                'model' => $model,
            ]);
        }
    }

    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }
    
    public function actionFlush(){
        Yii::$app->cache->flush();
        
        Yii::$app->getSession()->setFlash('success', [
            'message' => Yii::t('app', 'Cache Flushed'),
        ]);        
        
        $this->redirect('index');
    }    
}
