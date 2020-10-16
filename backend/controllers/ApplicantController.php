<?php

namespace backend\controllers;

use Yii;
use backend\models\Applicant;
use backend\models\User;
use backend\models\Religion;
use backend\models\Citizenship;
use backend\models\ApplicantSearch;

use backend\models\ApplicantAcademic;
use backend\models\ApplicantAlmamater;
use backend\models\ApplicantFamily;
use backend\models\ApplicantGrade;
use backend\models\ApplicantDocument;
use backend\models\ApplicantStanding;

use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper; 

use common\helper\Helper;
/**
 * ApplicantController implements the CRUD actions for Applicant model.
 */
class ApplicantController extends Controller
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
     * Lists all Applicant models.
     * @return mixed
     */
    public function actionIndex()
    {
        if(Yii::$app->user->can('index-applicant')){
            $searchModel = new ApplicantSearch;
            $dataProvider = $searchModel->search(Yii::$app->request->getQueryParams());

            $genderStatusList   = Applicant::getArrayGenderStatus();
            $finalStatusList    = Applicant::getArrayFinalStatus();
            $approvalStatusList = Applicant::getArrayApprovalStatus();
            $userList           = ArrayHelper::map(User::find()->asArray()->all(), 'id','email');

            return $this->render('index', [
                'dataProvider' => $dataProvider,
                'searchModel' => $searchModel,
                'userList' => $userList,
                'finalStatusList'=>$finalStatusList,
                'approvalStatusList'=>$approvalStatusList,
                'genderStatusList' => $genderStatusList
            ]);  
        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }          
    }

    /**
     * Lists all Applicant models.
     * @return mixed
     */
    public function actionFinalize()
    {
        if(Yii::$app->user->can('create-applicant')){
            $searchModel = new ApplicantSearch;
            $dataProvider = $searchModel->search(Yii::$app->request->getQueryParams());

            $userList               = ArrayHelper::map(User::find()->asArray()->all(), 'id','email');
            $finalStatusList        = Applicant::getArrayFinalStatus();
            $approvalStatusList     = Applicant::getArrayApprovalStatus();

            return $this->render('finalize', [
                'dataProvider' => $dataProvider,
                'searchModel' => $searchModel,
                'userList' => $userList,
                'finalStatusList' => $finalStatusList,
                'approvalStatusList' => $approvalStatusList
            ]);

        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }          
    }    
    
    public function actionDoFinale($id){
        if(Yii::$app->user->can('create-applicant')){
            
            $transaction = \Yii::$app->db->beginTransaction();
            try {             
 
                $model                  = Applicant::find()->where(['id'=>$id])->one();
                $finalStatus            = $model->final_status;
                
                if($finalStatus==Applicant::FINAL_STATUS_NO){
                    $finalStatus=Applicant::FINAL_STATUS_YES;
                }else{
                    $finalStatus=Applicant::FINAL_STATUS_NO;
                }      
                
                $model->final_status    = $finalStatus;
                $model->save();
                $transaction->commit();
                Yii::$app->getSession()->setFlash('success', ['message' => Yii::t('app', 'Data '.'['.$model->record_number.'] '. $model->title.' '.strip_tags($model->getOneFinalStatus($model->final_status)).' Finalisasi')]);
                return $this->redirect(['finalize']);                
            }
            catch (\Exception $e) {
                $transaction->rollBack();
                throw $e;
            }             
        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }         
    }    
    
    
    public function actionApproval()
    {
        if(Yii::$app->user->can('create-applicant')){
            $searchModel = new ApplicantSearch;
            $dataProvider = $searchModel->search(Yii::$app->request->getQueryParams());

            $userList               = ArrayHelper::map(User::find()->asArray()->all(), 'id','email');
            $finalStatusList        = Applicant::getArrayFinalStatus();
            $approvalStatusList     = Applicant::getArrayApprovalStatus();

            return $this->render('approval', [
                'dataProvider' => $dataProvider,
                'searchModel' => $searchModel,
                'userList' => $userList,
                'finalStatusList' => $finalStatusList,
                'approvalStatusList' => $approvalStatusList
            ]);

        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }          
    }        
    
    public function actionApprove($id){
        if(Yii::$app->user->can('create-applicant')){
            
            $transaction = \Yii::$app->db->beginTransaction();
            try {             
            
                $model                  = Applicant::find()->where(['id'=>$id])->one();
                $model->approval_status = Applicant::APPROVAL_STATUS_APPROVE;
                $model->date_approval   = time();
                $model->approved_by     = Yii::$app->user->id;
                $model->save();
                $transaction->commit();
                Yii::$app->getSession()->setFlash('success', ['message' => Yii::t('app', 'Data '.'['.$model->record_number.'] Status : '. strip_tags($model->getOneFinalStatus($model->approval_status)))]);
                return $this->redirect(['approval']);                
            }
            catch (\Exception $e) {
                $transaction->rollBack();
                throw $e;
            }             
        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }         
    }
    
    public function actionReject($id){
        if(Yii::$app->user->can('create-applicant')){
            
            $transaction = \Yii::$app->db->beginTransaction();
            try {             
                $model                  = Applicant::find()->where(['id'=>$id])->one();
                $model->approval_status = Applicant::APPROVAL_STATUS_REJECT;
                $model->approved_by     = Yii::$app->user->id;
                $model->date_approval   = time();
                $model->date_final      = time();
                $model->save();
                $transaction->commit();
                Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', 'Data '.'['.$model->record_number.'] Status : '. strip_tags($model->getOneFinalStatus($model->approval_status)))]);
                return $this->redirect(['approval']);                
            }
            catch (\Exception $e) {
                $transaction->rollBack();
                throw $e;
            }                       
        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }           
    }    
    
    /**
     * Displays a single Applicant model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        if(Yii::$app->user->can('view-applicant')){
            
            $model              = $this->findModel($id);
            $userList           = ArrayHelper::map(User::find()->asArray()->where(['id'=>$model->user_id])->all(), 'id', 'email');
            $religionList       = ArrayHelper::map(Religion::find()->asArray()->all(), 'id','title');
            $citizenshipList    = ArrayHelper::map(Citizenship::find()->asArray()->all(), 'id','title');
            
            $ganderList         = Applicant::getArrayGenderStatus();
            $bloodTypeList      = Applicant::getArrayBloodType();
            $childStatusList    = Applicant::getArrayChildStatus();
            $finalStatusList    = Applicant::getArrayFinalStatus();
            $approvalStatusList = Applicant::getArrayApprovalStatus();
            
            $oldFile = $model->getImageFile();
            $oldAvatar = $model->file_name;
            //$oldFileName = $model->title;

            if ($model->load(Yii::$app->request->post())) {
                // process uploaded image file instance
                $image = $model->uploadImage();

                // revert back if no valid file instance uploaded
                if ($image === false) {
                    $model->file_name = $oldAvatar;
                    //$model->title = $oldFileName;
                }

                if ($model->save()) {
                    // upload only if valid uploaded file instance found
                    if ($image !== false) { // delete old and overwrite
                        file_exists($oldFile) ? unlink($oldFile) : '' ;
                        $path = $model->getImageFile();
                        $image->saveAs($path);
                    }
                    return $this->redirect(['view', 'id'=>$model->id]);
                } else {
                    // error in saving model
                }
            }        
            else {
                return $this->render('view', [
                    'model'                 => $model,
                    'userList'              => $userList,
                    'religionList'          => $religionList,
                    'citizenshipList'       => $citizenshipList,
                    'ganderList'            => $ganderList,
                    'bloodTypeList'         => $bloodTypeList,
                    'childStatusList'       => $childStatusList,
                    'finalStatusList'       => $finalStatusList,
                    'approvalStatusList'    => $approvalStatusList
                ]);
            }             
        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }          
    }

    /**
     * Creates a new Applicant model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        if(Yii::$app->user->can('create-applicant')){
            $model              = new Applicant;
            $userList           = ArrayHelper::map(User::find()->asArray()->all(), 'id','email');
            $religionList       = ArrayHelper::map(Religion::find()->asArray()->all(), 'id','title');
            $citizenshipList    = ArrayHelper::map(Citizenship::find()->asArray()->all(), 'id','title');
            $ganderList         = Applicant::getArrayGenderStatus();

            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('create', [
                    'model' => $model,
                    'userList'=>$userList,
                    'religionList'=>$religionList,
                    'citizenshipList'=>$citizenshipList,
                    'ganderList'=>$ganderList
                ]);
            }
        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }         
    }

    /**
     * Updates an existing Applicant model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        if(Yii::$app->user->can('update-applicant')){
            $model              = $this->findModel($id);
            $userList           = ArrayHelper::map(User::find()->asArray()->all(), 'id','email');
            $religionList       = ArrayHelper::map(Religion::find()->asArray()->all(), 'id','title');
            $citizenshipList    = ArrayHelper::map(Citizenship::find()->asArray()->all(), 'id','title');
            $ganderList         = Applicant::getArrayGenderStatus();

            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('update', [
                    'model' => $model,
                    'userList'=>$userList,
                    'religionList'=>$religionList,
                    'citizenshipList'=>$citizenshipList,
                    'ganderList'=>$ganderList
                ]);
            }
        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }         
    }

    /**
     * Deletes an existing Applicant model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        if(Yii::$app->user->can('delete-applicant')){
            $model = $this->findModel($id);
            $transaction = \Yii::$app->db->beginTransaction();

            try {

                $applicantAcademic = ApplicantAcademic::find()->where(['applicant_id'=>$model->id])->one();
                if(!empty($applicantAcademic)){$applicantAcademic->delete();};
                
                $applicantAlmamater = ApplicantAlmamater::find()->where(['applicant_id'=>$model->id])->one();
                if(!empty($applicantAlmamater)){$applicantAlmamater->delete();};                    
                
                $applicantStanding = ApplicantStanding::find()->where(['applicant_id'=>$model->id])->one();
                if(!empty($applicantStanding)){$applicantStanding->delete();};                   
                
                $applicantFamilies = ApplicantFamily::find()->where(['applicant_id'=>$model->id])->all();
                foreach ($applicantFamilies as $applicantFamilyModel) {
                    $applicantFamilyModel->delete();
                }
                
                $applicantGrades = ApplicantGrade::find()->where(['applicant_id'=>$model->id])->all();
                foreach ($applicantGrades as $applicantGradeModel) {
                    $applicantGradeModel->delete();
                }                
                
                $applicantDocuments = ApplicantDocument::find()->where(['applicant_id'=>$model->id])->all();
                foreach ($applicantDocuments as $applicantDocumentModel) {
                    
                    $applicantDocumentModel->deleteAsset();
                    $applicantDocumentModel->delete();
                }         
                
                $model->deleteImage();
                $model->delete();
                
                $user = User::find()->where(['id'=>$model->user_id])->one();
                $user->delete();
                                
                
                $transaction->commit();
                Yii::$app->getSession()->setFlash('primary', ['message' => Yii::t('app', 'Data berhasil dihapus.')]);
                return $this->redirect(['index']);
             
            } catch (\Exception $e) {
                $transaction->rollBack();
                throw $e;
            } catch (\Throwable $e) {
                $transaction->rollBack();
                throw $e;
            }
            

        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }          
    }

    /**
     * Finds the Applicant model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Applicant the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Applicant::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
