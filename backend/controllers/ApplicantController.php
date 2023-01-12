<?php

namespace backend\controllers;

use Yii;
use backend\models\Applicant;
use backend\models\Event;
use backend\models\User;
use backend\models\Religion;
use backend\models\ApplicantSearch;

use backend\models\ApplicantAlmamater;
use backend\models\ApplicantFamily;
use backend\models\ApplicantGrade;
use backend\models\ApplicantGradeSearch;
use backend\models\ApplicantDocument;
use backend\models\ApplicantDocumentSearch;
use backend\models\ApplicantStanding;

use backend\models\Course;
use backend\models\EducationalStage;
use backend\models\Income;
use backend\models\Occupation;
use backend\models\Residence;
use backend\models\Semester;
use backend\models\Transportation;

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
            $dataProvider->query->andWhere('tx_event.is_active ='.Event::IS_ACTIVE_ENABLED);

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
    public function actionFinalize($id=null)
    {
        if(Yii::$app->user->can('create-applicant')){
            
            if(!empty($id)){
                $transaction = \Yii::$app->db->beginTransaction();
                try {             

                    $model                  = Applicant::find()->where(['id'=>$id])->one();
                    $finalStatus            = $model->final_status;

                    if($finalStatus==Applicant::FINAL_STATUS_NO){
                        $finalStatus=Applicant::FINAL_STATUS_YES;
                        $model->date_final = time();
                    }else{
                        $finalStatus=Applicant::FINAL_STATUS_NO;
                        $model->date_final = null;
                    }      

                    $model->final_status    = $finalStatus;
                    
                    $model->save();
                    $transaction->commit();
                    Yii::$app->getSession()->setFlash('success', ['message' => Yii::t('app', 'Data '.'['.$model->record_number.'] '. $model->title.' '.strip_tags($model->getOneFinalStatus($model->final_status)).' Finalisasi')]);
                }
                catch (\Exception $e) {
                    $transaction->rollBack();
                    throw $e;
                } 
            }

            $searchModel = new ApplicantSearch;
            $dataProvider = $searchModel->search(Yii::$app->request->getQueryParams());

            $userList               = ArrayHelper::map(User::find()->asArray()->all(), 'id','email');
            $finalStatusList        = Applicant::getArrayFinalStatus();
            $approvalStatusList     = Applicant::getArrayApprovalStatus();

            return $this->redirect(['view', 'id'=>$model->id]);
            
//            return $this->render('finalize', [
//                'dataProvider' => $dataProvider,
//                'searchModel' => $searchModel,
//                'userList' => $userList,
//                'finalStatusList' => $finalStatusList,
//                'approvalStatusList' => $approvalStatusList
//            ]);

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
                Yii::$app->getSession()->setFlash('success', ['message' => Yii::t('app', 'Data '.'['.$model->record_number.'] Status : '. strip_tags($model->getOneApprovalStatus($model->approval_status)))]);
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
                //$model->date_final      = time();
                $model->save();
                $transaction->commit();
                Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', 'Data '.'['.$model->record_number.'] Status : '. strip_tags($model->getOneApprovalStatus($model->approval_status)))]);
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
    public function actionView($id,$title=null)
    {
        if(Yii::$app->user->can('view-applicant')){
            
            $model              = $this->findModel($id);
            $userList           = ArrayHelper::map(User::find()->asArray()->where(['id'=>$model->user_id])->all(), 'id', 'email');
            $religionList       = ArrayHelper::map(Religion::find()->asArray()->all(), 'id','title');
            $citizenshipList    = Applicant::getArrayCitizenshipStatus();
            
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
                
                
                /*
                 * ALMAMATER VARIABEL   
                 */
                $almamaterModel         = ApplicantAlmamater::find()->where(['applicant_id'=>$model->id])->one();
                $educationalStageList   = ArrayHelper::map(EducationalStage::find()->asArray()->all(), 'id','title');
                $residenceList          = ArrayHelper::map(Residence::find()->asArray()->all(), 'id','title');
                $transportationList     = ArrayHelper::map(Transportation::find()->asArray()->all(), 'id','title');
                $schoolStatusList       = ApplicantAlmamater::getArraySchoolStatus();
                $tuitionPayerList       = ApplicantAlmamater::getArrayTuitionPayer();

                //END ALMAMATER VARIABEL   

                
                /*
                 * FAMILY VARIABEL   
                 */
                
                $fatherModel            = ApplicantFamily::find()->where(['applicant_id'=>$model->id,'family_type'=> ApplicantFamily::FAMILY_TYPE_FATHER])->one();
                $motherModel            = ApplicantFamily::find()->where(['applicant_id'=>$model->id,'family_type'=> ApplicantFamily::FAMILY_TYPE_MOTHER])->one();
                $guardianModel          = ApplicantFamily::find()->where(['applicant_id'=>$model->id,'family_type'=> ApplicantFamily::FAMILY_TYPE_GUARDIAN])->one();
                
                $applicantList          = ArrayHelper::map(Applicant::find()->where(['id'=>$model->id])->asArray()->all(), 'id','title');
                $religionList           = ArrayHelper::map(Religion::find()->asArray()->all(), 'id','title');
                $educationalStageList   = ArrayHelper::map(EducationalStage::find()->asArray()->all(), 'id','title');
                $occupationList         = ArrayHelper::map(Occupation::find()->asArray()->all(), 'id','title');
                $incomeList             = ArrayHelper::map(Income::find()->asArray()->all(), 'id','title');
                $citizenshipList        = Applicant::getArrayCitizenshipStatus();

                $familyTypeList         = $familyTypeList = ApplicantFamily::getArrayModule();

                //END FAMILY VARIABEL   

                /*
                 * GRADE VARIABEL   
                 */
                
                $gradeSearchModel = new ApplicantGradeSearch;
                $gradeDataProvider = $gradeSearchModel->search(Yii::$app->request->getQueryParams());
                $gradeDataProvider->query->andWhere(['applicant_id'=> $model->id]);
                $semesterList  = ArrayHelper::map(Semester::find()->asArray()->all(), 'id','title');
                $courseList  = ArrayHelper::map(Course::find()->asArray()->all(), 'id','title');
                
                //END GRADE VARIABEL 
                
                /*
                 * DOCUMENT VARIABEL   
                 */
                
                $documentSearchModel = new ApplicantDocumentSearch;
                $documentDataProvider = $documentSearchModel->search(Yii::$app->request->getQueryParams());
                $documentDataProvider->query->andWhere(['applicant_id'=> $model->id])->orderBy(['document_status'=>SORT_DESC]);
                $documentStatusList = ApplicantDocument::getArrayModule();
                //END DOCUMENT VARIABEL 
                
                
                return $this->render('view', [
                    //BIODATA TAB
                    'model'                 => $model,
                    'userList'              => $userList,
                    'religionList'          => $religionList,
                    'citizenshipList'       => $citizenshipList,
                    'ganderList'            => $ganderList,
                    'bloodTypeList'         => $bloodTypeList,
                    'childStatusList'       => $childStatusList,
                    'finalStatusList'       => $finalStatusList,
                    'approvalStatusList'    => $approvalStatusList,
                    
                    //ALMAMATER TAB
                    'almamaterModel'        => $almamaterModel,
                    'educationalStageList'  => $educationalStageList,
                    'residenceList'         => $residenceList,
                    'transportationList'    => $transportationList,
                    'schoolStatusList'      => $schoolStatusList,
                    'tuitionPayerList'      => $tuitionPayerList,
                    
                    //FAMILY TAB  
                    'fatherModel'           => $fatherModel,
                    'motherModel'           => $motherModel,
                    'guardianModel'         => $guardianModel,
                    'applicantList'         => $applicantList,
                    'familyTypeList'        => $familyTypeList,
                    //'religionList'          => $religionList,
                    'educationalStageList'  => $educationalStageList,
                    'occupationList'        => $occupationList,
                    'incomeList'            => $incomeList,
                    //'citizenshipList'       => $citizenshipList,
                    
                    //GRADE
                    'gradeSearchModel'=>$gradeSearchModel,
                    'gradeDataProvider'=>$gradeDataProvider,
                    'semesterList'=>$semesterList,
                    'courseList'=>$courseList,
                    
                    //DOCUMENT
                    'documentSearchModel'=>$documentSearchModel,
                    'documentDataProvider'=>$documentDataProvider,
                    'documentStatusList'=>$documentStatusList,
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
            $citizenshipList    = Applicant::getArrayCitizenshipStatus();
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
            $citizenshipList    = Applicant::getArrayCitizenshipStatus();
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
