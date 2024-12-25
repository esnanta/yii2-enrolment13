<?php

namespace backend\controllers;

use common\helper\Helper;
use common\models\Applicant;
use common\models\ApplicantGrade;
use common\models\ApplicantGradeSearch;
use common\models\Course;
use common\models\Event;
use common\models\Semester;
use Yii;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;

/**
 * ApplicantGradeController implements the CRUD actions for ApplicantGrade model.
 */
class ApplicantGradeController extends Controller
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
     * Lists all ApplicantGrade models.
     * @return mixed
     */
    public function actionIndex()
    {
        if(Yii::$app->user->can('index-applicant')){
            $searchModel = new ApplicantGradeSearch;
            $dataProvider = $searchModel->search(Yii::$app->request->getQueryParams());
            $dataProvider->query->andWhere('tx_event.is_active ='.Event::IS_ACTIVE_ENABLED);
            
            $courseList         = ArrayHelper::map(Course::find()->asArray()->all(), 'id','title');
            $semesterList       = ArrayHelper::map(Semester::find()->asArray()->all(), 'id','title');
            
            return $this->render('index', [
                'dataProvider' => $dataProvider,
                'searchModel' => $searchModel,
                'courseList' => $courseList,
                'semesterList' => $semesterList
            ]);         
        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }           
    }

    /**
     * Displays a single ApplicantGrade model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        if(Yii::$app->user->can('view-applicant')){
            $model = $this->findModel($id);
            
            $applicantList      = ArrayHelper::map(Applicant::find()->where(['id'=>$model->applicant_id])->asArray()->all(), 'id','title');
            $courseList         = ArrayHelper::map(Course::find()->asArray()->all(), 'id','title');
            $semesterList       = ArrayHelper::map(Semester::find()->asArray()->all(), 'id','title');
            
            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('view', [
                    'model' => $model,
                    'applicantList' => $applicantList,
                    'courseList' => $courseList,
                    'semesterList' => $semesterList                    
                ]);
            }        
        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }        
    }

    /**
     * Creates a new ApplicantGrade model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        if(Yii::$app->user->can('create-applicant')){
            $model = new ApplicantGrade;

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
     * Updates an existing ApplicantGrade model.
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
     * Deletes an existing ApplicantGrade model.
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
     * Finds the ApplicantGrade model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return \common\models\ApplicantGrade the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = ApplicantGrade::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
