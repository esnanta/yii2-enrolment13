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
use backend\models\Blog;
use backend\models\Note;
use backend\models\NoteType;
use backend\models\Lookup;
use backend\models\AuthAssignment;
use backend\models\Staff;
/**
 * Site controller
 */
class SiteController extends Controller
{
    
    private $yearList=[
        '2017'=>'2017','2018'=>'2018','2019'=>'2019','2020'=>'2020',
    ];    
    
    private $monthList =[
                'januari','februari','maret', 
                'april','mei','juni', 
                'juli','agustus','september', 
                'oktober','november', 'desember',          
    ];    
    
    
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
        
        $cache          = Yii::$app->cache;
        $cacheModel     = Yii::$app->params['Cache_Model'];

        $profile        = $cache->getOrSet($cacheModel.Yii::$app->user->id, function () {
                                    return Profile::find()->where(['user_id' => Yii::$app->user->id])->one();
                        });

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
                'attributes' => ['create_time'],
                'defaultOrder' => ['create_time' => 'DESC']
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
        
        $blogs   = Blog::find()->where([
            'month_period'      => null
        ])
        ->limit(20);        
        
        foreach ($blogs->each(5) as $blogModel) {
            $blogModel->save();
        }
        
        $dataset = [];
        $datasetCounter = [];
        if ($model->load(Yii::$app->request->post())) {
            for($i=1;$i<=12;$i++){
                $dataset[] = Blog::countByMonthPeriod($model->option_year, $i);
                $datasetCounter[] = Blog::getCounterByMonthPeriod($model->option_year, $i);
            }            
        }
        else{
            
            for($i=1;$i<=12;$i++){
                $dataset[] = Blog::countByMonthPeriod($currYear, $i);
                $datasetCounter[] = Blog::getCounterByMonthPeriod($currYear, $i);
            }              
        }
        return $this->render('summary',[
            'model'=>$model,
            'profile'=>$profile,
            'monthList'=>$this->monthList,
            'yearList'=>$this->yearList,
            'dataset'=>$dataset,
            'datasetCounter'=>$datasetCounter            
          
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
