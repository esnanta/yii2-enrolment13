<?php
namespace backend\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\helpers\ArrayHelper; 
use yii\data\ArrayDataProvider;

use common\models\LoginForm;
use common\models\ChartYearly;

use backend\models\Profile;
use backend\models\Applicant;
use backend\models\Blog;
use backend\models\Note;
use backend\models\NoteType;
use backend\models\AuthAssignment;
use backend\models\Staff;
/**
 * Site controller
 */
class SiteController extends Controller
{
    
    private $yearList=[
        '2022'=>'2022',
    ];    
    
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
      
        $noteTypeList   = ArrayHelper::map(NoteType::find()->asArray()->all(), 'id','title');
        $staffList      = ArrayHelper::map(Staff::find()->asArray()->all(), 'id','title');
        $queryNote      = Note::find()->all();        
        
        $providerNote   = new ArrayDataProvider([
            'allModels' => $queryNote,
            'pagination' => [
                    'pagesize' => 8,
            ],  
            'sort' => [
                'attributes' => ['created_at'],
                'defaultOrder' => ['created_at' => 'DESC']
            ],               
        ]);        
        
        $authAssignments = AuthAssignment::find()->where(['user_id'=>Yii::$app->user->id])->all();
        
        return $this->render('index',[
            'profile'           => $profile,
            'profileId'         => $profileId,
            'profileName'       => $profileName,
            'profileImage'      => $profileImage,
            'providerNote'      => $providerNote,
            'noteTypeList'      => $noteTypeList,
            'staffList'         => $staffList,
            'authAssignments'   => $authAssignments,
        ]);
    }

    public function actionSummary(){
        $profile = Profile::find()->where(['user_id' => Yii::$app->user->id])->one();
        
        $model      = new ChartYearly;
        $currYear   = date('Y',time());
        
        $model->option_year = $currYear;
        
        $dateStart      = strtotime(Yii::$app->params['Register_Date_Start']." -2 days");
        $dateEnd        = strtotime(Yii::$app->params['Register_Date_Due']." +2 days");

        $datediff       = abs($dateEnd-$dateStart) ;
        
        $years          = floor($datediff / (365 * 60 * 60 * 24));
        $months         = floor(($datediff - $years * 365 * 60 * 60 * 24) / (30 * 60 * 60 * 24));
        $days           = floor(($datediff - $years * 365 * 60 * 60 * 24 - $months * 30 * 60 * 60 *24) / (60 * 60 * 24));
        
        $formatDateDiff = $days;

        $this->dateList[]   = date('d-m', strtotime("+0 day", $dateStart)) ;
        $yearMonth          = date('Y-m', strtotime("+1 day", $dateStart));
        $day                = date('d', strtotime("+1 day", $dateStart));
        
        $datasetDaily[]     = Applicant::countDaily($yearMonth,$day);
        $datasetFinal[]     = Applicant::countFinal($yearMonth,$day);
        
        for($i=0;$i<$formatDateDiff;$i++){
            $this->dateList[]   = date('d-m', strtotime("+1 day", $dateStart));
            
            $yearMonth          = date('Y-m', strtotime("+1 day", $dateStart));
            $day                = date('d', strtotime("+1 day", $dateStart));
            
            $datasetDaily[]     = Applicant::countDaily($yearMonth,$day);
            $datasetFinal[]     = Applicant::countFinal($yearMonth,$day);
            
            $dateStart          = strtotime("+1 day", $dateStart);
            
            
        }

        $countMale = Applicant::countGender(Applicant::GENDER_STATUS_MALE);
        $countFemale = Applicant::countGender(Applicant::GENDER_STATUS_FEMALE);
        
        return $this->render('summary',[
            'model'=>$model,
            'profile'=>$profile,
            'dateList'=>$this->dateList,
            'yearList'=>$this->yearList,
            'datasetDaily'=>$datasetDaily,
            'datasetFinal'=>$datasetFinal,
            'countMale'=>$countMale,
            'countFemale'=>$countFemale,
          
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
