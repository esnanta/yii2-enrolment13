<?php

namespace backend\controllers;

use Yii;
use backend\models\ApplicantAcademic;
use backend\models\ApplicantAcademicSearch;
use backend\models\AcademicYear;
use backend\models\Applicant;
use backend\models\Lookup;
use backend\models\Residence;
use backend\models\Transportation;

use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper; 

use common\helper\Helper;
/**
 * ApplicantAcademicController implements the CRUD actions for ApplicantAcademic model.
 */
class ApplicantAcademicController extends Controller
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
     * Lists all ApplicantAcademic models.
     * @return mixed
     */
    public function actionIndex()
    {
        if(Yii::$app->user->can('index-applicant')){
            $searchModel        = new ApplicantAcademicSearch;
            $dataProvider       = $searchModel->search(Yii::$app->request->getQueryParams());
            $academicYearList   = ArrayHelper::map(AcademicYear::find()->asArray()->all(), 'id','title');
            
            return $this->render('index', [
                'dataProvider' => $dataProvider,
                'searchModel' => $searchModel,
                'academicYearList' => $academicYearList
            ]);            
        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }          
    }

    /**
     * Displays a single ApplicantAcademic model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        if(Yii::$app->user->can('view-applicant')){
            $model                  = $this->findModel($id);
            $applicantList          = ArrayHelper::map(Applicant::find()->where(['id'=>$model->applicant_id])->asArray()->all(), 'id','title');
            $academicYearList       = ArrayHelper::map(AcademicYear::find()->asArray()->all(), 'id','title');
            $residenceList          = ArrayHelper::map(Residence::find()->asArray()->all(), 'id','title');
            $transportationList     = ArrayHelper::map(Transportation::find()->asArray()->all(), 'id','title');
            $tuitionPayerList       = ArrayHelper::map(Lookup::find()->where(['category' => Yii::$app->params['LookupCategory_TuitionPayer']])->asArray()->all(), 'id','title');
            
            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('view', [
                    'model' => $model,
                    'applicantList' => $applicantList,
                    'academicYearList' => $academicYearList,
                    'residenceList' => $residenceList,
                    'transportationList' => $transportationList,
                    'tuitionPayerList' => $tuitionPayerList,
                ]);
            }           
        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }          
    }

    /**
     * Creates a new ApplicantAcademic model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        if(Yii::$app->user->can('create-applicant')){
            $model = new ApplicantAcademic;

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
     * Updates an existing ApplicantAcademic model.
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
     * Deletes an existing ApplicantAcademic model.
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
     * Finds the ApplicantAcademic model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return ApplicantAcademic the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = ApplicantAcademic::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
