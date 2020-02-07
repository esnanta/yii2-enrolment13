<?php

namespace backend\controllers;

use Yii;
use backend\models\ApplicantAlmamater;
use backend\models\ApplicantAlmamaterSearch;
use backend\models\EducationalStage;
use backend\models\Applicant;
use backend\models\Residence;
use backend\models\Transportation;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper; 

use common\helper\Helper;
/**
 * ApplicantAlmamaterController implements the CRUD actions for ApplicantAlmamater model.
 */
class ApplicantAlmamaterController extends Controller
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
     * Lists all ApplicantAlmamater models.
     * @return mixed
     */
    public function actionIndex()
    {
        if(Yii::$app->user->can('index-applicant')){
            $searchModel            = new ApplicantAlmamaterSearch;
            $dataProvider           = $searchModel->search(Yii::$app->request->getQueryParams());
            
            $educationalStageList   = ArrayHelper::map(EducationalStage::find()->asArray()->all(), 'id','title');
            $residenceList          = ArrayHelper::map(Residence::find()->asArray()->all(), 'id','title');
            $transportationList     = ArrayHelper::map(Transportation::find()->asArray()->all(), 'id','title');
            $schoolStatusList       = ApplicantAlmamater::getArraySchoolStatus();
            $tuitionPayerList       = ApplicantAlmamater::getArrayTuitionPayer();            

            return $this->render('index', [
                'dataProvider'          => $dataProvider,
                'searchModel'           => $searchModel,
                'educationalStageList'  => $educationalStageList,
                'residenceList'         => $residenceList,
                'transportationList'    => $transportationList,
                'schoolStatusList'      => $schoolStatusList,
                'tuitionPayerList'      => $tuitionPayerList
            ]);      
        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }           
    }

    /**
     * Displays a single ApplicantAlmamater model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        if(Yii::$app->user->can('view-applicant')){
            $model                  = $this->findModel($id);
            $applicantList          = ArrayHelper::map(Applicant::find()->where(['id'=>$model->applicant_id])->asArray()->all(), 'id','title');
            $educationalStageList   = ArrayHelper::map(EducationalStage::find()->asArray()->all(), 'id','title');
            $residenceList          = ArrayHelper::map(Residence::find()->asArray()->all(), 'id','title');
            $transportationList     = ArrayHelper::map(Transportation::find()->asArray()->all(), 'id','title');
            $schoolStatusList       = ApplicantAlmamater::getArraySchoolStatus();
            $tuitionPayerList       = ApplicantAlmamater::getArrayTuitionPayer();
            
            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('view', [
                    'model'                 => $model,
                    'applicantList'         => $applicantList,
                    'educationalStageList'  => $educationalStageList,
                    'residenceList'         => $residenceList,
                    'transportationList'    => $transportationList,
                    'schoolStatusList'      => $schoolStatusList,
                    'tuitionPayerList'      => $tuitionPayerList
                ]);
            }  
        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }         
    }

    /**
     * Creates a new ApplicantAlmamater model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        if(Yii::$app->user->can('create-applicant')){
            $model = new ApplicantAlmamater;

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
     * Updates an existing ApplicantAlmamater model.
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
     * Deletes an existing ApplicantAlmamater model.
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
     * Finds the ApplicantAlmamater model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return ApplicantAlmamater the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = ApplicantAlmamater::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
