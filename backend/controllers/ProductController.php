<?php

namespace backend\controllers;

use common\helper\Helper;
use common\models\Pricing;
use common\models\Product;
use common\models\ProductFeature;
use common\models\ProductImage;
use common\models\ProductSearch;
use common\models\ProductType;
use Yii;
use yii\data\ArrayDataProvider;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;


/**
 * ProductController implements the CRUD actions for Product model.
 */
class ProductController extends Controller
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
     * Lists all Product models.
     * @return mixed
     */
    public function actionIndex()
    {
        if(Yii::$app->user->can('index-product')){
            $searchModel = new ProductSearch;
            $dataProvider = $searchModel->search(Yii::$app->request->getQueryParams());

            $productTypeList    = ArrayHelper::map(ProductType::find()->asArray()->all(), 'id','title');

            return $this->render('index', [
                'dataProvider' => $dataProvider,
                'searchModel' => $searchModel,
                'productTypeList' => $productTypeList,
            ]);
        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }          
    }

    /**
     * Displays a single Product model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        if(Yii::$app->user->can('view-product')){
            $model              = $this->findModel($id);
            $productTypeList    = ArrayHelper::map(ProductType::find()->asArray()->all(), 'id','title');       

            $providerProductFeature = new ArrayDataProvider([
                'allModels' => $model->productFeatures,
                'pagination' => [
                        'pagesize' => 24,
                ],  
                'sort' => [
                    'attributes' => ['created_at'],
                    'defaultOrder' => ['created_at' => SORT_DESC]
                ],               
            ]);         

            $providerProductImage = new ArrayDataProvider([
                'allModels' => $model->productImages,
                'pagination' => [
                        'pagesize' => 24,
                ],  
                'sort' => [
                    'attributes' => ['created_at'],
                    'defaultOrder' => ['created_at' => SORT_DESC]
                ],               
            ]);         

            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('view', [
                    'model' => $model,
                    'productTypeList'=>$productTypeList,   
                    'providerProductFeature'=>$providerProductFeature,
                    'providerProductImage'=>$providerProductImage
                ]);
            }
        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }          
    }

    /**
     * Creates a new Product model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        if(Yii::$app->user->can('create-product')){
            $model              = new Product;

            $productTypeList    = ArrayHelper::map(ProductType::find()->asArray()->all(), 'id','title');
            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('create', [
                    'model' => $model,
                    'productTypeList'=>$productTypeList                
                ]);
            }
        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }               
    }

    /**
     * Updates an existing Product model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        if(Yii::$app->user->can('update-product')){
            $model              = $this->findModel($id);
            $productTypeList    = ArrayHelper::map(ProductType::find()->asArray()->all(), 'id','title');

            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('update', [
                    'model' => $model,
                    'productTypeList'=>$productTypeList
                ]);
            }
        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }         
    }

    /**
     * Deletes an existing Product model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        if(Yii::$app->user->can('delete-product')){
            $model              = $this->findModel($id);
            $productFeatures    = ProductFeature::find()->where(['product_id'=>$id])->all();
            $productImages      = ProductImage::find()->where(['product_id'=>$id])->all();
            $pricings           = Pricing::find()->where(['product_id'=>$id])->all();


            $transaction = \Yii::$app->db->beginTransaction();
            try {

                foreach ($productFeatures as $productFeatureModel) {
                    $productFeatureModel->delete();
                }

                foreach ($productImages as $productImageModel) {
                    $productImageModel->delete();
                    $productImageModel->deleteImage();              
                }

                foreach ($pricings as $pricingModel) {
                    $pricingModel->deleteWithRelated();
                }            

                $model->delete();
                $transaction->commit();
                Yii::$app->session->setFlash('success', 'Product deleted');
                return $this->redirect(['index']);
            } 
            catch (\Exception $e) {
                $transaction->rollBack();
                throw $e;
            } 
            catch (\Throwable $e) {
                $transaction->rollBack();
                throw $e;
            }

            return $this->redirect(['view', 'id' => $model->id]);
        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }         
        
    }

    /**
     * Finds the Product model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return \common\models\Product the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Product::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }    
}
