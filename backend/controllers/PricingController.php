<?php

namespace backend\controllers;

use common\helper\Helper;
use common\models\Measure;
use common\models\Pricing;
use common\models\PricingSearch;
use common\models\Product;
use common\models\ProductFeature;
use common\models\ProductSearch;
use common\models\ProductType;
use kartik\widgets\ActiveForm;
use Yii;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

/**
 * PricingController implements the CRUD actions for Pricing model.
 */
class PricingController extends Controller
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
     * Lists all Pricing models.
     * @return mixed
     */
    public function actionIndex()
    {
        if(Yii::$app->user->can('index-pricing')){
            $searchModel = new PricingSearch();
            $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

            return $this->render('index', [
                'searchModel' => $searchModel,
                'dataProvider' => $dataProvider,
            ]);
        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }          
    }

    /**
     * Displays a single Pricing model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        if(Yii::$app->user->can('view-pricing')){
            $model          = $this->findModel($id);

            $productList    = ArrayHelper::map(Product::find()->asArray()->all(), 'id','title');
            $measureList    = ArrayHelper::map(Measure::find()->asArray()->all(), 'id','title');        

            $providerPricingDetail = new \yii\data\ArrayDataProvider([
                'allModels' => $model->pricingDetails,
            ]);
            return $this->render('view', [
                'model'                 => $this->findModel($id),
                'providerPricingDetail' => $providerPricingDetail,
                'productList'           => $productList,
                'measureList'           => $measureList
            ]);
        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }         
    }

    
    /**
     * Lists all Customer models.
     * @return mixed
     */
    public function actionSelect($module)//MODULE YANG DIPILIH
    {
        if(Yii::$app->user->can('create-pricing')){
            $searchModel        = new ProductSearch;
            $dataProvider       = $searchModel->search(Yii::$app->request->getQueryParams());

            $productTypeList    = ArrayHelper::map(ProductType::find()->asArray()->all(), 'id','title');

            //tidak ada attribute device_status
            //$dataProvider->query->where(['<>','device_status', Lookup::getId(Yii::$app->params['LookupToken_DeviceStatusDisconnect'])]);

            return $this->render('select', [
                'dataProvider' => $dataProvider,
                'searchModel' => $searchModel,
                'productTypeList'=>$productTypeList,
                'module'=>$module, //MODULE YANG DIPILIH
            ]);   
        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }        
    }        
    
    /**
     * Creates a new Pricing model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate($id)
    {
        if(Yii::$app->user->can('create-pricing')){
            $model              = new Pricing();
            $model->product_id  = $id;
            $model->quantity    = 1;
            $model->price       = 0;

            if (Yii::$app->request->isAjax && $model->loadAll(Yii::$app->request->post())) {
                Yii::$app->response->format = Response::FORMAT_JSON; 
                return ActiveForm::validateMultiple($model->pricingDetails);
            }           

            $productList        = ArrayHelper::map(Product::find()->asArray()->all(), 'id','title');
            $measureList        = ArrayHelper::map(Measure::find()->asArray()->all(), 'id','title');

            $productFeatures = ProductFeature::find()->where(['product_id'=>$id])->all();
            $pricingDetails []='';        

            if ($model->loadAll(Yii::$app->request->post()) && $model->saveAll()) {
                return $this->redirect(['view', 'id' => $model->id]);
            } 
            else {

                foreach ($productFeatures as $productFeatureModel) {

                    $pricingDetails [] = [
                        'feature_id'        => $productFeatureModel->feature_id,
                        'sequence'          => $productFeatureModel->sequence,
                        'description'       => $productFeatureModel->description,

                        'dummy_feature_id'        => $productFeatureModel->feature_id,
                        'dummy_sequence'          => $productFeatureModel->sequence,
                        'dummy_description'       => $productFeatureModel->description,                    
                    ];                 

                }              

                //HAPUS ELEMEN 0 KARENA NILAINYA NULL
                //SUPAYA TAMPILAN FORM TIDAK ADA TAMBAHAN
                //FORM DETAIL YANG KOSONG
                array_shift($pricingDetails);               

                return $this->render('create', [
                    'model'         => $model,
                    'productList'   => $productList,
                    'measureList'   => $measureList,
                    'pricingDetails'=> $pricingDetails,
                    'productFeatures'=>$productFeatures
                ]);
            }  
        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        } 
    }

    /**
     * Updates an existing Pricing model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        if(Yii::$app->user->can('update-pricing')){
            $model              = $this->findModel($id);

            $productList        = ArrayHelper::map(Product::find()->asArray()->all(), 'id','title');
            $measureList        = ArrayHelper::map(Measure::find()->asArray()->all(), 'id','title');

            if (Yii::$app->request->isAjax && $model->loadAll(Yii::$app->request->post())) {
                Yii::$app->response->format = Response::FORMAT_JSON; 
                return ActiveForm::validateMultiple($model->pricingDetails);
            }                     

            if ($model->loadAll(Yii::$app->request->post()) && $model->saveAll()) {
                return $this->redirect(['view', 'id' => $model->id]);
            } else {

                $formatter = \Yii::$app->formatter;
                $model->quantity = $formatter->asDecimal($model->quantity);            
                $model->price = $formatter->asDecimal($model->price); 

    //            $allPricingDetails   = \common\models\PricingDetail::findAll(['pricing_id'=>$id]);
    //            $pricingDetails[]=[];
    //            foreach ($allPricingDetails as $allOutletDetailModel) {
    //                $pricingDetails[]=[
    //                    'id'                => $allOutletDetailModel->id,
    //                    'feature_id'        => $allOutletDetailModel->device_type,
    //                    'title'             => $allOutletDetailModel->device_status,
    //                    'description'       => $formatter->asDecimal($allOutletDetailModel->monthly_bill),
    //                    'assembly_cost'     => $formatter->asDecimal($allOutletDetailModel->assembly_cost),
    //                    'verlock'           => $allOutletDetailModel->verlock,
    //                ];
    //            }              

                return $this->render('update', [
                    'model' => $model,
                    'productList'   => $productList,
                    'measureList'   => $measureList,
                    'pricingDetails'=> $model->pricingDetails                
                ]);
            } 
        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }      
    }

    /**
     * Deletes an existing Pricing model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        if(Yii::$app->user->can('delete-occupation')){
            $this->findModel($id)->deleteWithRelated();

            return $this->redirect(['index']);
        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }          
    }

    
    /**
     * Finds the Pricing model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return \common\models\Pricing the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Pricing::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
    
    /**
    * Action to load a tabular form grid
    * for PricingDetail
    * @author Yohanes Candrajaya <moo.tensai@gmail.com>
    * @author Jiwantoro Ndaru <jiwanndaru@gmail.com>
    *
    * @return mixed
    */
    public function actionAddPricingDetail()
    {
        if (Yii::$app->request->isAjax) {
            $row = Yii::$app->request->post('PricingDetail');
            if((Yii::$app->request->post('isNewRecord') && Yii::$app->request->post('_action') == 'load' && empty($row)) || Yii::$app->request->post('_action') == 'add')
                $row[] = [];
            return $this->renderAjax('_formPricingDetail', ['row' => $row]);
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
