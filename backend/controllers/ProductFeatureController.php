<?php

namespace backend\controllers;

use common\helper\Helper;
use common\models\Feature;
use common\models\Product;
use common\models\ProductFeature;
use common\models\ProductFeatureSearch;
use Yii;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;

/**
 * ProductFeatureController implements the CRUD actions for ProductFeature model.
 */
class ProductFeatureController extends Controller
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
     * Lists all ProductFeature models.
     * @return mixed
     */
    public function actionIndex()
    {
        if(Yii::$app->user->can('index-product')){
            $searchModel = new ProductFeatureSearch;
            $dataProvider = $searchModel->search(Yii::$app->request->getQueryParams());

            return $this->render('index', [
                'dataProvider' => $dataProvider,
                'searchModel' => $searchModel,
            ]);
        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }          
    }

    /**
     * Displays a single ProductFeature model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        if(Yii::$app->user->can('view-product')){
            $model = $this->findModel($id);
            $productList        = ArrayHelper::map(Product::find()->asArray()->all(), 'id','title');
            $featureList    = ArrayHelper::map(Feature::find()->asArray()->all(), 'id','title');
            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('view', [
                    'model' => $model,
                    'productList'=>$productList,
                    'featureList'=>$featureList,                  
                ]);
            }
        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }          
    }

    /**
     * Creates a new ProductFeature model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate($id)
    {
        if(Yii::$app->user->can('create-product')){
            $model              = new ProductFeature;
            $model->product_id  = $id;
            $productList        = ArrayHelper::map(Product::find()->asArray()->all(), 'id','title');

            $featureList = ArrayHelper::map(
                    Feature::find()
                        ->select('id, title')
                        ->asArray()
                        ->all(), 'id', 'title');        

            if ($model->load(Yii::$app->request->post())) {

                $transaction = \Yii::$app->db->beginTransaction();
                try { 

                    foreach ($model->feature_id as $i=>$featureId) {

                        $feature                        = Feature::find()->where(['id'=>$featureId])->one();
                        $feature_title                  = $feature->title;

                        $productFeature                 = new ProductFeature;
                        $productFeature->product_id     = $model->product_id;
                        $productFeature->feature_id     = $featureId;
                        $productFeature->title          = $feature_title;
                        $productFeature->sequence       = ($i+1);
                        $productFeature->description    = $feature->description;
                        $productFeature->save();
                    }

                    $transaction->commit();
                    return $this->redirect(['/product/view', 'id' => $id]); //id = customer id 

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
            else {
                return $this->render('create', [
                    'model' => $model,
                    'productList'=>$productList,
                    'featureList'=>$featureList,
                ]);
            }
        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }          
    }

    /**
     * Updates an existing ProductFeature model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        if(Yii::$app->user->can('update-product')){
            $model          = $this->findModel($id);
            $productList    = ArrayHelper::map(Product::find()->asArray()->all(), 'id','title');
            $featureList    = ArrayHelper::map(Feature::find()->asArray()->all(), 'id','title');

            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('update', [
                    'model' => $model,
                    'productList'=>$productList,
                    'featureList'=>$featureList,                
                ]);
            }
        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }          
    }

    /**
     * Deletes an existing ProductFeature model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        if(Yii::$app->user->can('delete-product')){
            $this->findModel($id)->delete();

            return $this->redirect(['index']);
        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }           
    }

    /**
     * Finds the ProductFeature model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return \common\models\ProductFeature the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = ProductFeature::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
