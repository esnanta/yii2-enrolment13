<?php

namespace backend\controllers;

use Yii;
use backend\models\ApplicantFamily;
use backend\models\ApplicantFamilySearch;
use backend\models\Applicant;
use backend\models\Lookup;
use backend\models\Religion;
use backend\models\EducationalStage;
use backend\models\Occupation;
use backend\models\Income;
use backend\models\Citizenship;

use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper; 

use common\helper\Helper;
/**
 * ApplicantFamilyController implements the CRUD actions for ApplicantFamily model.
 */
class ApplicantFamilyController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['post'],
                ],
            ],
        ];
    }

    /**
     * Lists all ApplicantFamily models.
     * @return mixed
     */
    public function actionIndex()
    {
        if(Yii::$app->user->can('index-applicant')){
            $searchModel = new ApplicantFamilySearch;
            $dataProvider = $searchModel->search(Yii::$app->request->getQueryParams());
            $dataProvider->query->andWhere('tx_event.is_active ='.Event::IS_ACTIVE_ENABLED);
            
            $occupationList = ArrayHelper::map(Occupation::find()->asArray()->all(), 'id','title');
            $incomeList     = ArrayHelper::map(Income::find()->asArray()->all(), 'id','title');
            $familyTypeList = ApplicantFamily::getArrayModule();
            
            return $this->render('index', [
                'dataProvider' => $dataProvider,
                'searchModel' => $searchModel,
                'familyTypeList' => $familyTypeList,
                'occupationList' => $occupationList,
                'incomeList' => $incomeList
            ]); 
        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }        
    }

    /**
     * Displays a single ApplicantFamily model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        if(Yii::$app->user->can('view-applicant')){
            $model                  = $this->findModel($id);
            $applicantList          = ArrayHelper::map(Applicant::find()->where(['id'=>$model->applicant_id])->asArray()->all(), 'id','title');
            $religionList           = ArrayHelper::map(Religion::find()->asArray()->all(), 'id','title');
            $educationalStageList   = ArrayHelper::map(EducationalStage::find()->asArray()->all(), 'id','title');
            $occupationList         = ArrayHelper::map(Occupation::find()->asArray()->all(), 'id','title');
            $incomeList             = ArrayHelper::map(Income::find()->asArray()->all(), 'id','title');
            $citizenshipList        = Applicant::getArrayCitizenshipStatus();
            
            $familyTypeList         = $familyTypeList = ApplicantFamily::getArrayModule();
            
            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('view', [
                    'model'                 => $model,
                    'applicantList'         => $applicantList,
                    'familyTypeList'        => $familyTypeList,
                    'religionList'          => $religionList,
                    'educationalStageList'  => $educationalStageList,
                    'occupationList'        => $occupationList,
                    'incomeList'            => $incomeList,
                    'citizenshipList'       => $citizenshipList,
                ]);
            }
        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }          
    }

    /**
     * Creates a new ApplicantFamily model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        if(Yii::$app->user->can('create-applicant')){
            $model = new ApplicantFamily;

            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('create', [
                    'model' => $model,
                ]);
            }
        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }          
    }

    /**
     * Updates an existing ApplicantFamily model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        if(Yii::$app->user->can('update-applicant')){
            $model = $this->findModel($id);

            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('update', [
                    'model' => $model,
                ]);
            }
        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }         
    }

    /**
     * Deletes an existing ApplicantFamily model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        if(Yii::$app->user->can('delete-applicant')){
            $this->findModel($id)->delete();

            return $this->redirect(['index']);
        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }        
    }

    /**
     * Finds the ApplicantFamily model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return ApplicantFamily the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = ApplicantFamily::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
