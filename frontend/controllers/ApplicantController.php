<?php

namespace frontend\controllers;

use Yii;

use yii\base\Model;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
USE yii\data\ArrayDataProvider;

use backend\models\Applicant as Applicant;
use backend\models\ApplicantAcademic as ApplicantAcademic;
use backend\models\ApplicantAlmamater as ApplicantAlmamater;
use backend\models\ApplicantFamily as ApplicantFamily;
use backend\models\ApplicantGrade as ApplicantGrade;
use backend\models\ApplicantGradeSearch as ApplicantGradeSearch;
use backend\models\ApplicantDocument as ApplicantDocument;
use backend\models\ApplicantStanding as ApplicantStanding;
use backend\models\User as User;
use backend\models\Religion as Religion;
use backend\models\Income as Income;
use backend\models\Semester as Semester;
use backend\models\Course as Course;
use backend\models\Occupation as Occupation;
use backend\models\Citizenship as Citizenship;
use backend\models\Document as Document;
use backend\models\Lookup as Lookup;
use backend\models\AcademicYear as AcademicYear;
use backend\models\EducationalStage as EducationalStage;
use backend\models\Residence as Residence;
use backend\models\Transportation as Transportation;
use backend\models\Content as Content;

use common\helper\Helper;
/**
 * ApplicantController implements the CRUD actions for Applicant model.
 */
class ApplicantController extends Controller
{
    public $layout = "/column2_applicant";

    public $enableCsrfValidation = false;

    public function beforeAction($action) {
        $this->enableCsrfValidation = false;
        return parent::beforeAction($action);
    }

    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['post'],
                    'final' => ['post'],
                ],
            ],
        ];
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

            $model              = $this->findModelByUser($id);
            $userList           = ArrayHelper::map(User::find()->asArray()->all(), 'id','email');
            $religionList       = ArrayHelper::map(Religion::find()->asArray()->all(), 'id','title');
            $citizenshipList    = ArrayHelper::map(Citizenship::find()->asArray()->all(), 'id','title');
            $ganderList         = ArrayHelper::map(Lookup::find()->where(['category' => Yii::$app->params['LookupCategory_Gender']])->asArray()->all(), 'id','title');

            $bloodType= \Applicant::getArrayModule();

            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                return $this->redirect(['summary', 'title'=>$model->title]);
            } else {
                return $this->render('update', [
                    'model' => $model,
                    'userList'=>$userList,
                    'religionList'=>$religionList,
                    'citizenshipList'=>$citizenshipList,
                    'ganderList'=>$ganderList,
                    'bloodType'=>$bloodType,
                ]);
            }
        }
        else{
            Yii::$app->getSession()->setFlash('error', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }
    }

    /**
     * Updates an existing Applicant model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionPicture()
    {
        if(Yii::$app->user->can('update-applicant')){

            $model          = $this->findModelByUser(Yii::$app->user->identity->id);
            $oldFile        = $model->getImageFile();

            if ($model->load(Yii::$app->request->post())) {
                // process uploaded image file instance
                $image = $model->uploadImage();

                if ($model->save()) {
                    // upload only if valid uploaded file instance found
                    if ($image !== false) { // delete old and overwrite
                        file_exists($oldFile) ? unlink($oldFile) : '' ;
                        $path = $model->getImageFile();
                        $image->saveAs($path);
                    }
                    return $this->redirect(['summary', 'title'=>$model->title]);
                }
                else {
                    // error in saving model
                }
            }
            else {
                return $this->render('update', [
                    'model' => $model,
                ]);
            }
        }
        else{
            Yii::$app->getSession()->setFlash('error', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }
    }


    /**
     * Displays a single Applicant model.
     * @param integer $id
     * @return mixed
     */
    public function actionSummary($title=null){
        if(Yii::$app->user->can('view-applicant')){
            $model              = $this->findModelByUser(Yii::$app->user->identity->id);
            
            if(empty($model)){
                $applicant = new Applicant;
                $applicant->user_id = Yii::$app->user->identity->id;
                $applicant->save();  
                $model = $this->findModelByUser(Yii::$app->user->identity->id);
            }

            $cache          = Yii::$app->cache;
            $cacheModel     = Yii::$app->params['Cache_Model'];
            $cacheToken     = Yii::$app->params['Cache_Token'];

            $lookupTokenYes         = $cache->getOrSet($cacheToken.Yii::$app->params['LookupToken_YES'], function () {
                                        return Lookup::getId(Yii::$app->params['LookupToken_YES']);
                                    });            
            $lookupTokenNo          = $cache->getOrSet($cacheToken.Yii::$app->params['LookupToken_NO'], function () {
                                        return Lookup::getId(Yii::$app->params['LookupToken_NO']);
                                    }); 
                            
            //CACHE MODEL
            $lookupTypeFather       = $cache->getOrSet($cacheModel.Yii::$app->params['LookupToken_FamilyFather'], function () {
                                            return Lookup::find()->where(['token'=>Yii::$app->params['LookupToken_FamilyFather']])->one();
                                    });

            $lookupTypeMother       = $cache->getOrSet($cacheModel.Yii::$app->params['LookupToken_FamilyMother'], function () {
                                            return Lookup::find()->where(['token'=>Yii::$app->params['LookupToken_FamilyMother']])->one();
                                    });

            $lookupTypeGuardian     = $cache->getOrSet($cacheModel.Yii::$app->params['LookupToken_FamilyGuardian'], function () {
                                            return Lookup::find()->where(['token'=>Yii::$app->params['LookupToken_FamilyGuardian']])->one();
                                    });

            $applicant              = $this->findModelByUser(Yii::$app->user->identity->id);
            $applicantAcademic      = ApplicantAcademic::find()->where(['applicant_id'=>$applicant->id])->one();
            $applicantAlmamater     = ApplicantAlmamater::find()->where(['applicant_id'=>$applicant->id])->one();
            $applicantFather        = ApplicantFamily::find()->where(['applicant_id'=>$applicant->id,'family_type'=>$lookupTypeFather->id])->one();
            $applicantMother        = ApplicantFamily::find()->where(['applicant_id'=>$applicant->id,'family_type'=>$lookupTypeMother->id])->one();
            $applicantGuardian      = ApplicantFamily::find()->where(['applicant_id'=>$applicant->id,'family_type'=>$lookupTypeGuardian->id])->one();

            $semesters              = Semester::find()->all();
            $courses                = Course::find()->all();
            $documents              = Document::find()->all();
            
            if(empty($model->applicantStandings)){
                $applicantStanding = new ApplicantStanding;
                $applicantStanding->applicant_id = $model->id;
                $applicantStanding->title = $model->title;
                $applicantStanding->final_status = $lookupTokenNo;
                $applicantStanding->approval_status = $lookupTokenNo;
                $applicantStanding->save();                  
            }

            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                return $this->redirect(['summary', 'title'=>$model->title]);
            } else {
                return $this->render('summary', [
                    'applicant'             => $model,
                    'applicantAcademic'     => $applicantAcademic,
                    'applicantAlmamater'    => $applicantAlmamater,
                    'applicantFather'       => $applicantFather,
                    'applicantMother'       => $applicantMother,
                    'applicantGuardian'     => $applicantGuardian,
                    'semesters'             => $semesters,
                    'courses'               => $courses,
                    'documents'             => $documents,
                    'lookupTokenYes'        => $lookupTokenYes
                ]);
            }
        }
        else{
            Yii::$app->getSession()->setFlash('error', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }
    }

    public function actionFinal($title=null){
        if(Yii::$app->user->can('update-applicant')){
            $model = $this->findModelByUser(Yii::$app->user->identity->id);
            
            $cache              = Yii::$app->cache;
            $cacheToken         = Yii::$app->params['Cache_Token'];

            $lookupTokenYes     = $cache->getOrSet($cacheToken.Yii::$app->params['LookupToken_YES'], function () {
                                        return Lookup::getId(Yii::$app->params['LookupToken_YES']);
                                });         
            
            $applicantStanding = ApplicantStanding::find()->where(['applicant_id'=>$model->id])->one();
            $applicantStanding->final_status = $lookupTokenYes;
            $applicantStanding->date_final = time();
            $applicantStanding->save();
            
            $this->redirect(['summary', 'title'=>$model->title]);
        }
        else{
            Yii::$app->getSession()->setFlash('error', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }        
    }
    /**
     * Displays a single Applicant model.
     * @param integer $id
     * @return mixed
     */
    public function actionProfile($title=null)
    {
        if(Yii::$app->user->can('update-applicant')){
            $model                  = $this->findModelByUser(Yii::$app->user->identity->id);
            if(empty($model)){
                
                $applicant = new Applicant;
                $applicant->user_id = Yii::$app->user->identity->id;
                $applicant->save();  
                
                $model = $this->findModelByUser(Yii::$app->user->identity->id);
            }            
            
            
            $model->date_birth      = (empty($model->date_birth)) ? time() : $model->date_birth;

            $userList               = ArrayHelper::map(User::find()->asArray()->where(['id'=>$model->user_id])->all(), 'id', 'email');
            $religionList           = ArrayHelper::map(Religion::find()->asArray()->all(), 'id','title');
            $citizenshipList        = ArrayHelper::map(Citizenship::find()->asArray()->all(), 'id','title');
            $ganderList             = ArrayHelper::map(Lookup::find()->where(['category' => Yii::$app->params['LookupCategory_Gender']])->asArray()->all(), 'id','title');
            $bloodTypeList          = ArrayHelper::map(Lookup::find()->where(['category' => Yii::$app->params['LookupCategory_BloodType']])->asArray()->all(), 'id','title');
            $childStatusList        = ArrayHelper::map(Lookup::find()->where(['category' => Yii::$app->params['LookupCategory_ChildStatus']])->asArray()->all(), 'id','title');

            $cache              = Yii::$app->cache;
            $cacheToken         = Yii::$app->params['Cache_Token'];

            $lookupTokenYes     = $cache->getOrSet($cacheToken.Yii::$app->params['LookupToken_YES'], function () {
                                        return Lookup::getId(Yii::$app->params['LookupToken_YES']);
                                });             

            $editMode           = ($model->getFinalStatus() == $lookupTokenYes) ? false : true;            
            
            
            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                return $this->redirect(['applicant/profile', 'title'=>$model->title]);
            } else {
                return $this->render('profile', [
                    'model'             => $model,
                    'userList'          => $userList,
                    'religionList'      => $religionList,
                    'citizenshipList'   => $citizenshipList,
                    'ganderList'        => $ganderList,
                    'bloodTypeList'     => $bloodTypeList,
                    'childStatusList'   => $childStatusList,
                    'editMode'          => $editMode
                ]);
            }
        }
        else{
            Yii::$app->getSession()->setFlash('error', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }
    }

    /**
     * Displays a single Applicant model.
     * @param integer $id
     * @return mixed
     */
    public function actionAcademic($title=null)
    {
        if(Yii::$app->user->can('update-applicant')){
            $applicant              = $this->findModelByUser(Yii::$app->user->identity->id);
            $model                  = ApplicantAcademic::find()->where(['applicant_id'=>$applicant->id])->one();
            if(empty($model)){
                
                $applicantAcademic = new ApplicantAcademic;
                $applicantAcademic->applicant_id = $applicant->id;
                $applicantAcademic->save();                

                $model = ApplicantAcademic::find()->where(['applicant_id'=>$applicant->id])->one();
            }  
            
            
            $cache                  = Yii::$app->cache;
            $cacheToken             = Yii::$app->params['Cache_Token'];

            $lookupTokenYes         = $cache->getOrSet($cacheToken.Yii::$app->params['LookupToken_YES'], function () {
                                            return Lookup::getId(Yii::$app->params['LookupToken_YES']);
                                    });             

            $editMode               = ($applicant->getFinalStatus() == $lookupTokenYes) ? false : true;              
            
            $applicantList          = ArrayHelper::map(Applicant::find()->asArray()->where(['user_id'=>$applicant->user_id])->all(), 'id', 'title');
            $academicYearList       = ArrayHelper::map(AcademicYear::find()->asArray()->all(), 'id','title');
            $residenceList          = ArrayHelper::map(Residence::find()->asArray()->all(), 'id','title');
            $transportationList     = ArrayHelper::map(Transportation::find()->asArray()->all(), 'id','title');
            $tuitionPayerList       = ArrayHelper::map(Lookup::find()->where(['category' => Yii::$app->params['LookupCategory_TuitionPayer']])->asArray()->all(), 'id','title');
       
            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                return $this->redirect(['applicant/academic', 'title'=>$model->title]);
            } else {
                return $this->render('academic', [
                    'model'                 => $model,
                    'applicantList'         => $applicantList,
                    'academicYearList'      => $academicYearList,
                    'residenceList'         => $residenceList,
                    'transportationList'    => $transportationList,
                    'tuitionPayerList'      => $tuitionPayerList,
                    'editMode'              => $editMode
                ]);
            }
        }
        else{
            Yii::$app->getSession()->setFlash('error', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }
    }

    /**
     * Displays a single Applicant model.
     * @param integer $id
     * @return mixed
     */
    public function actionAlmamater($title=null)
    {
        if(Yii::$app->user->can('update-applicant')){
            $applicant              = $this->findModelByUser(Yii::$app->user->identity->id);
            $model                  = ApplicantAlmamater::find()->where(['applicant_id'=>$applicant->id])->one();
            
            if(empty($model)){
                
                $applicantAlmamater = new ApplicantAlmamater;
                $applicantAlmamater->applicant_id = $applicant->id;
                $applicantAlmamater->save();                

                $model = ApplicantAlmamater::find()->where(['applicant_id'=>$applicant->id])->one();
            } 
            
            $cache                  = Yii::$app->cache;
            $cacheToken             = Yii::$app->params['Cache_Token'];

            $lookupTokenYes         = $cache->getOrSet($cacheToken.Yii::$app->params['LookupToken_YES'], function () {
                                            return Lookup::getId(Yii::$app->params['LookupToken_YES']);
                                    });             

            $editMode               = ($applicant->getFinalStatus() == $lookupTokenYes) ? false : true;              
            
            $applicantList          = ArrayHelper::map(Applicant::find()->asArray()->where(['user_id'=>$applicant->user_id])->all(), 'id', 'title');
            $educationalStageList   = ArrayHelper::map(EducationalStage::find()->asArray()->all(), 'id','title');
            $schoolStatusList       = ArrayHelper::map(Lookup::find()->where(['category' => Yii::$app->params['LookupCategory_SchoolStatus']])->asArray()->all(), 'id','title');

            (empty($model->description)) ? $model->description='No Telpon Wali Kelas & Guru BP : ' : $model->description;
            
            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                return $this->redirect(['applicant/almamater', 'title'=>$model->title]);
            } else {
                return $this->render('almamater', [
                    'model'                 => $model,
                    'applicantList'         => $applicantList,
                    'educationalStageList'  => $educationalStageList,
                    'schoolStatusList'      => $schoolStatusList,
                    'editMode'              => $editMode
                ]);
            }
        }
        else{
            Yii::$app->getSession()->setFlash('error', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }
    }

    /**
     * Displays a single Applicant model.
     * @param integer $id
     * @return mixed
     */
    public function actionFamily($type,$title=null)
    {
        if(Yii::$app->user->can('update-applicant')){
            $applicant      = $this->findModelByUser(Yii::$app->user->identity->id);
            $cache          = Yii::$app->cache;
            $cacheToken     = Yii::$app->params['Cache_Token'];

            $familyTypeId   = $cache->getOrSet($cacheToken.Yii::$app->params['LookupToken_FamilyFather'], function () {
                                        return Lookup::getId(Yii::$app->params['LookupToken_FamilyFather']);
                            });

            if($type==Yii::$app->params['LookupToken_FamilyMother']){
                $familyTypeId   = $cache->getOrSet($cacheToken.Yii::$app->params['LookupToken_FamilyMother'], function () {
                                            return Lookup::getId(Yii::$app->params['LookupToken_FamilyMother']);
                                });
            }
            elseif($type==Yii::$app->params['LookupToken_FamilyGuardian']){
                $familyTypeId   = $cache->getOrSet($cacheToken.Yii::$app->params['LookupToken_FamilyGuardian'], function () {
                                            return Lookup::getId(Yii::$app->params['LookupToken_FamilyGuardian']);
                                });
            }

            
            $lookupTokenYes         = $cache->getOrSet($cacheToken.Yii::$app->params['LookupToken_YES'], function () {
                                            return Lookup::getId(Yii::$app->params['LookupToken_YES']);
                                    });             

            $editMode               = ($applicant->getFinalStatus() == $lookupTokenYes) ? false : true;                  
            
            
            $checkApplicantFamily = ApplicantFamily::find()
                    ->where(['applicant_id'=>$applicant->id, 'family_type'=>$familyTypeId])
                    ->one();

            if(empty($checkApplicantFamily)){
                ////////////////////////////////////////////////////////////////
                $newFamily                  = new ApplicantFamily();
                $newFamily->applicant_id    = $applicant->id;
                $newFamily->family_type     = $familyTypeId;
                $newFamily->save();
            }

            $model      = ApplicantFamily::find()->where([
                            'applicant_id'=>$applicant->id,
                            'family_type'=>$familyTypeId,
                        ])->one();

            $familyTypeList         = ArrayHelper::map(Lookup::find()->where(['category' => Yii::$app->params['LookupCategory_FamilyType']])->asArray()->all(), 'id','title');
            $religionList           = ArrayHelper::map(Religion::find()->asArray()->all(), 'id','title');
            $educationalStageList   = ArrayHelper::map(EducationalStage::find()->asArray()->all(), 'id','title');
            $occupationList         = ArrayHelper::map(Occupation::find()->asArray()->all(), 'id','title');
            $incomeList             = ArrayHelper::map(Income::find()->asArray()->all(), 'id','title');
            $citizenshipList        = ArrayHelper::map(Citizenship::find()->asArray()->all(), 'id','title');

            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                return $this->redirect(['applicant/family', 'type' => $type, 'title'=>$applicant->title]);
            }
            else {
                return $this->render('family', [
                    'model'                 => $model,
                    'familyTypeList'        => $familyTypeList,
                    'religionList'          => $religionList,
                    'educationalStageList'  => $educationalStageList,
                    'occupationList'        => $occupationList,
                    'incomeList'            => $incomeList,
                    'citizenshipList'       => $citizenshipList,
                    'editMode'              => $editMode
                ]);
            }
        }
        else{
            Yii::$app->getSession()->setFlash('error', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }
    }

    /**
     * Displays a single Applicant model.
     * @param integer $id
     * @return mixed
     */
    public function actionSemester($id, $title=null)
    {
        if(Yii::$app->user->can('update-applicant')){
            $model      = Semester::find()->where(['id'=>$id])->one();
            $applicant  = $this->findModelByUser(Yii::$app->user->identity->id);

            
            $cache                  = Yii::$app->cache;
            $cacheToken             = Yii::$app->params['Cache_Token'];

            $lookupTokenYes         = $cache->getOrSet($cacheToken.Yii::$app->params['LookupToken_YES'], function () {
                                            return Lookup::getId(Yii::$app->params['LookupToken_YES']);
                                    });             

            $editMode               = ($applicant->getFinalStatus() == $lookupTokenYes) ? false : true;             
            
            
            $searchModel = new ApplicantGradeSearch;
            $dataProvider = $searchModel->search(Yii::$app->request->getQueryParams());
            $dataProvider->query->andWhere(['applicant_id'=> $applicant->id,'semester_id'=>$model->id]);

            $checkApplicantGrade = ApplicantGrade::find()
                ->where(['applicant_id'=>$applicant->id,'semester_id'=>$model->id])->all();

            $semesterList  = ArrayHelper::map(Semester::find()->where(['id'=>$model->id])->asArray()->all(), 'id','title');
            $courseList  = ArrayHelper::map(Course::find()->asArray()->all(), 'id','title');

            if(empty($checkApplicantGrade)){
                $transaction = \Yii::$app->db->beginTransaction();
                try {          
                    ////////////////////////////////////////////////////////////////
                    $courses = Course::find()->orderBy(['sequence'=>SORT_ASC])->all();
                    foreach ($courses as $courseModel) {
                        $newGrade                   = new ApplicantGrade();
                        $newGrade->applicant_id     = $applicant->id;
                        $newGrade->course_id        = $courseModel->id;
                        $newGrade->title            = $courseModel->title;
                        $newGrade->semester_id      = $model->id;
                        $newGrade->grade            = 0;
                        $newGrade->save();
                    }
                    
                    $transaction->commit();
                    //PANGGIL LAGI SUPAYA DATA BISA TAMPIL
                    //SETELAH DISIMPAN
                    $applicant = $this->findModelByUser(Yii::$app->user->identity->id);                    
                } 
                catch (\Exception $e) {
                    $transaction->rollBack();
                    throw $e;
                } 
                catch (\Throwable $e) {
                    $transaction->rollBack();
                    throw $e;
                }    
                
            }

            return $this->render('semester', [
                'model' => $model,
                'applicant' => $applicant,
                'dataProvider' => $dataProvider,
                'searchModel' => $searchModel,
                'semesterList' => $semesterList,
                'courseList' => $courseList,
                'editMode' => $editMode
            ]);
        }
        else{
            Yii::$app->getSession()->setFlash('error', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }
    }

    /**
     * Displays a single Applicant model.
     * @param integer $id
     * @return mixed
     */
    public function actionRecapitulation($title=null)
    {
        if(Yii::$app->user->can('update-applicant')){

            $applicant  = $this->findModelByUser(Yii::$app->user->identity->id);

            $searchModel = new ApplicantGradeSearch;
            $dataProvider = $searchModel->search(Yii::$app->request->getQueryParams());
            $dataProvider->query->andWhere(['applicant_id'=> $applicant->id]);
            $dataProvider->pagination = ['pageSize' => 50];

            $semesterList   = ArrayHelper::map(Semester::find()->asArray()->all(), 'id','title');
            $courseList     = ArrayHelper::map(Course::find()->asArray()->all(), 'id','title');

            return $this->render('recapitulation', [
                'applicant' => $applicant,
                'dataProvider' => $dataProvider,
                'searchModel' => $searchModel,
                'semesterList' => $semesterList,
                'courseList' => $courseList
            ]);
        }
        else{
            Yii::$app->getSession()->setFlash('error', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }
    }

    /**
     * Displays a single Applicant model.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdateGrade($id, $title=null)
    {
        if(Yii::$app->user->can('update-applicant')){
            $applicant  = $this->findModelByUser(Yii::$app->user->identity->id);
            $semester   = Semester::find()->where(['id'=>$id])->one();
            $models     = ApplicantGrade::find()->where(['applicant_id'=>$applicant->id,'semester_id'=>$semester->id]);

            $courseList = ArrayHelper::map(Course::find()->asArray()->all(), 'id','title');

            if (Model::loadMultiple($models->all(), Yii::$app->request->post(), 'ApplicationGrade') && Model::validateMultiple($models->all())) {

                $transaction = \Yii::$app->db->beginTransaction();
                try
                {
                    foreach ($models->all() as $i=>$modelApplicantGrade) {
                        {
                            if(isset($_POST['ApplicationGrade'][$i])){
                                $modelApplicantGrade->attributes=$_POST['ApplicationGrade'][$i];
                                $modelApplicantGrade->save();
                            }
                        }
                    }
                    $transaction->commit();

                    Yii::$app->getSession()->setFlash('success', ['message' => Yii::t('app', 'Data berhasil disimpan.')]);
                    return $this->redirect(['applicant/semester', 'id' => $semester->id,'title'=>$semester->title]);
                }
                catch (\Exception $e) {
                    $transaction->rollBack();
                    throw $e;
                }
                catch (\Throwable $e) {
                    $transaction->rollBack();
                    throw $e;
                }

            }
            else {
                return $this->render('grade', [
                    'models'                    => $models,
                    'courseList'                => $courseList,
                ]);
            }
        }
        else{
            Yii::$app->getSession()->setFlash('error', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }
    }

    
    /**
     * Displays a single Applicant model.
     * @param integer $id
     * @return mixed
     */
    public function actionDocument($id, $title=null)
    {
        if(Yii::$app->user->can('update-applicant')){
            
            $applicant              = $this->findModelByUser(Yii::$app->user->identity->id);
            $model                  = ApplicantDocument::find()->where(['id'=>$id, 'applicant_id'=>$applicant->id])->one();
            $documentList           = ArrayHelper::map(Document::find()->asArray()->all(), 'id','title');
            $documentStatusList     = ArrayHelper::map(Lookup::find()->where(['category' => Yii::$app->params['LookupCategory_YesNo']])->asArray()->all(), 'id','title');
            
            $checkApplicantDocument = ApplicantDocument::find()
                ->where(['applicant_id'=>$applicant->id])->all();

            if(empty($checkApplicantDocument)){
                ////////////////////////////////////////////////////////////////
                $documents = Document::find()->orderBy(['sequence'=>SORT_ASC])->all();
                foreach ($documents as $documentModel) {
                    $newDocument                   = new ApplicantDocument();
                    $newDocument->applicant_id     = $applicant->id;
                    $newDocument->document_id      = $documentModel->id;
                    $newDocument->title            = $documentModel->title;
                    $newDocument->quantity         = 0;
                    $newDocument->save();
                }
                //PANGGIL LAGI SUPAYA DATA BISA TAMPIL
                //SETELAH DISIMPAN
                $applicant = $this->findModelByUser(Yii::$app->user->identity->id);
            }

            return $this->render('document', [
                'model' => $model,
                'applicant' => $applicant,
                'documentList' => $documentList,
                'documentStatusList' => $documentStatusList
            ]);
        }
        else{
            Yii::$app->getSession()->setFlash('error', ['message' => Yii::t('app', Helper::getAccessDenied())]);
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
            $this->findModelByUser($id)->delete();

            return $this->redirect(['index']);
        }
        else{
            Yii::$app->getSession()->setFlash('error', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }
    }

    /**
     * Deletes an existing ProductImage model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDeleteImage()
    {
        if(Yii::$app->user->can('delete-applicant')){
            $model              = $this->findModelByUser(Yii::$app->user->identity->id);
            // validate deletion and on failure process any exception
            // e.g. display an error message
            if ($model->delete()) {
                if (!$model->deleteImage()) {
                    Yii::$app->session->setFlash('error', 'Error deleting image');
                }
            }

            return $this->redirect(['applicant/profile', 'title'=>$model->title]);
        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }
    }

    public function actionPrintDocument($title=null){

        $cache          = Yii::$app->cache;
        $cacheModel     = Yii::$app->params['Cache_Model'];


        $logoLeft               = Content::find()->where(['token'=>Yii::$app->params['Home8_Logo_Report_Kiri']])->one();
        $logoRight              = Content::find()->where(['token'=>Yii::$app->params['Home8_Logo_Report_Kanan']])->one();

        //CACHE MODEL
        $lookupTypeFather       = $cache->getOrSet($cacheModel.Yii::$app->params['LookupToken_FamilyFather'], function () {
                                        return Lookup::find()->where(['token'=>Yii::$app->params['LookupToken_FamilyFather']])->one();
                                });

        $lookupTypeMother       = $cache->getOrSet($cacheModel.Yii::$app->params['LookupToken_FamilyMother'], function () {
                                        return Lookup::find()->where(['token'=>Yii::$app->params['LookupToken_FamilyMother']])->one();
                                });

        $lookupTypeGuardian     = $cache->getOrSet($cacheModel.Yii::$app->params['LookupToken_FamilyGuardian'], function () {
                                        return Lookup::find()->where(['token'=>Yii::$app->params['LookupToken_FamilyGuardian']])->one();
                                });

        $applicant              = $this->findModelByUser(Yii::$app->user->identity->id);
        $applicantAcademic      = ApplicantAcademic::find()->where(['applicant_id'=>$applicant->id])->one();
        $applicantAlmamater     = ApplicantAlmamater::find()->where(['applicant_id'=>$applicant->id])->one();
        $applicantFather        = ApplicantFamily::find()->where(['applicant_id'=>$applicant->id,'family_type'=>$lookupTypeFather->id])->one();
        $applicantMother        = ApplicantFamily::find()->where(['applicant_id'=>$applicant->id,'family_type'=>$lookupTypeMother->id])->one();
        $applicantGuardian      = ApplicantFamily::find()->where(['applicant_id'=>$applicant->id,'family_type'=>$lookupTypeGuardian->id])->one();

        
        $courses                = Course::find()->orderBy(['id'=>SORT_ASC])->all();
        $semesters              = Semester::find()->orderBy(['id'=>SORT_ASC])->all();

        $userList               = ArrayHelper::map(User::find()->asArray()->where(['id'=>$applicant->user_id])->all(), 'id', 'email');
        $religionList           = ArrayHelper::map(Religion::find()->asArray()->all(), 'id','title');
        $citizenshipList        = ArrayHelper::map(Citizenship::find()->asArray()->all(), 'id','title');
        $ganderList             = ArrayHelper::map(Lookup::find()->where(['category' => Yii::$app->params['LookupCategory_Gender']])->asArray()->all(), 'id','title');
        $bloodTypeList          = ArrayHelper::map(Lookup::find()->where(['category' => Yii::$app->params['LookupCategory_BloodType']])->asArray()->all(), 'id','title');
        $childStatusList        = ArrayHelper::map(Lookup::find()->where(['category' => Yii::$app->params['LookupCategory_ChildStatus']])->asArray()->all(), 'id','title');
        $applicantList          = ArrayHelper::map(Applicant::find()->asArray()->where(['user_id'=>$applicant->user_id])->all(), 'id', 'title');
        $academicYearList       = ArrayHelper::map(AcademicYear::find()->asArray()->all(), 'id','title');
        $residenceList          = ArrayHelper::map(Residence::find()->asArray()->all(), 'id','title');
        $transportationList     = ArrayHelper::map(Transportation::find()->asArray()->all(), 'id','title');
        $tuitionPayerList       = ArrayHelper::map(Lookup::find()->where(['category' => Yii::$app->params['LookupCategory_TuitionPayer']])->asArray()->all(), 'id','title');
        $educationalStageList   = ArrayHelper::map(EducationalStage::find()->asArray()->all(), 'id','title');
        $schoolStatusList       = ArrayHelper::map(Lookup::find()->where(['category' => Yii::$app->params['LookupCategory_SchoolStatus']])->asArray()->all(), 'id','title');
        $familyTypeList         = ArrayHelper::map(Lookup::find()->where(['category' => Yii::$app->params['LookupCategory_FamilyType']])->asArray()->all(), 'id','title');
        $occupationList         = ArrayHelper::map(Occupation::find()->asArray()->all(), 'id','title');
        $incomeList             = ArrayHelper::map(Income::find()->asArray()->all(), 'id','title');

        return $this->render('print_document', [

            'logoLeft'              => $logoLeft,
            'logoRight'             => $logoRight,

            'applicant'             => $applicant,
            'applicantAcademic'     => $applicantAcademic,
            'applicantAlmamater'    => $applicantAlmamater,
            'applicantFather'       => $applicantFather,
            'applicantMother'       => $applicantMother,
            'applicantGuardian'     => $applicantGuardian,

            'courses'               => $courses,
            'semesters'             => $semesters,
            
            'userList'              => $userList,
            'religionList'          => $religionList,
            'citizenshipList'       => $citizenshipList,
            'ganderList'            => $ganderList,
            'bloodTypeList'         => $bloodTypeList,
            'childStatusList'       => $childStatusList,

            'applicantList'         => $applicantList,
            'academicYearList'      => $academicYearList,
            'residenceList'         => $residenceList,
            'transportationList'    => $transportationList,
            'tuitionPayerList'      => $tuitionPayerList,
            'educationalStageList'  => $educationalStageList,
            'schoolStatusList'      => $schoolStatusList,
            'familyTypeList'        => $familyTypeList,
            'occupationList'        => $occupationList,
            'incomeList'            => $incomeList,

            'editMode'              => false
        ]);

    }
    
    
    public function actionPrintCard($title=null){

        //CACHE CONTENT
        $logoLeft           = Content::find()->where(['token'=>Yii::$app->params['Home8_Logo_Report_Kiri']])->one();
        $logoRight          = Content::find()->where(['token'=>Yii::$app->params['Home8_Logo_Report_Kanan']])->one();
        $keteranganKartu    = Content::find()->where(['token'=>Yii::$app->params['Home8_Keterangan_Kartu']])->one();
                                   
                        
        $applicant              = $this->findModelByUser(Yii::$app->user->identity->id);
        $applicantAlmamater     = ApplicantAlmamater::find()->where(['applicant_id'=>$applicant->id])->one();
        
        $courses                = Course::find()->orderBy(['id'=>SORT_ASC])->all();
        $semesters              = Semester::find()->orderBy(['id'=>SORT_ASC])->all();        
        
        return $this->render('print_card', [

            'logoLeft'              => $logoLeft,
            'logoRight'             => $logoRight,
            'keteranganKartu'       => $keteranganKartu,
            'applicant'             => $applicant,
            'applicantAlmamater'    => $applicantAlmamater,
            'courses'               => $courses,
            'semesters'             => $semesters

        ]);

    }    
    
    /**
     * Finds the Applicant model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Applicant the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModelByUser($id)
    {
        if (($model = Applicant::find()->where(['user_id'=>$id])->one()) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
