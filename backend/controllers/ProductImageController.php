<?php

namespace backend\controllers;

use Yii;
use backend\models\Product;
use backend\models\ProductImage;
use backend\models\ProductImageSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\ForbiddenHttpException;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper; 

use common\helper\Helper;
/**
 * ProductImageController implements the CRUD actions for ProductImage model.
 */
class ProductImageController extends Controller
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
     * Lists all ProductImage models.
     * @return mixed
     */
    public function actionIndex()
    {
        if(Yii::$app->user->can('index-product')){
            $searchModel = new ProductImageSearch;
            $dataProvider = $searchModel->search(Yii::$app->request->getQueryParams());

            $productList    = ArrayHelper::map(Product::find()->asArray()->all(), 'id','title');

            return $this->render('index', [
                'dataProvider' => $dataProvider,
                'searchModel' => $searchModel,
                'productList'=>$productList
            ]);
        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }          
    }

    /**
     * Displays a single ProductImage model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        if(Yii::$app->user->can('view-product')){
            $model          = $this->findModel($id);
            $productList    = ArrayHelper::map(Product::find()->asArray()->all(), 'id','title');

            $oldFile = $model->getImageFile();
            $oldAvatar = $model->file_name;
            $oldFileName = $model->title;        

            if ($model->load(Yii::$app->request->post())) {

                // process uploaded image file instance
                $image = $model->uploadImage();

                // revert back if no valid file instance uploaded
                if ($image === false) {
                    $model->file_name = $oldAvatar;
                    $model->title = $oldFileName;
                }

                if ($model->save()) {
                    // upload only if valid uploaded file instance found
                    if ($image !== false) { // delete old and overwrite
                        file_exists($oldFile) ? unlink($oldFile) : '' ;
                        $path = $model->getImageFile();
                        $image->saveAs($path);
                    }
                    return $this->redirect(['product/view', 'id' => $model->product_id]);
                } 
                else {
                    // error in saving model
                }            

            } else {
                return $this->render('view', [
                    'model' => $model,
                    'productList'=>$productList
                ]);
            }
        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }            
    }

    /**
     * Creates a new ProductImage model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate($id,$title=null)
    {
        if(Yii::$app->user->can('create-product')){
            $model = new ProductImage;
            $model->product_id  = $id;
            $productList        = ArrayHelper::map(Product::find()->asArray()->all(), 'id','title');

            if ($model->load(Yii::$app->request->post())) {
                // process uploaded image file instance
                $image = $model->uploadImage();    

                if ($model->save()) {
                    // upload only if valid uploaded file instance found
                    if ($image !== false) {
                        $path = $model->getImageFile();
                        $image->saveAs($path);
                    }
                    Yii::$app->session->setFlash('success', ['message' => Yii::t('app', 'Data gambar berhasil disimpan.')]);
                    return $this->redirect(['product/view', 'id' => $model->product_id]);
                } 
                else {
                    // error in saving model
                }              
            } 
            else {
                return $this->render('create', [
                    'model' => $model,
                    'productList'=>$productList
                ]);
            }
        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }          
    }

    /**
     * Updates an existing ProductImage model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        if(Yii::$app->user->can('update-product')){
            $model = $this->findModel($id);

            $productList        = ArrayHelper::map(Product::find()->asArray()->all(), 'id','title');

            $oldFile = $model->getImageFile();
            $oldAvatar = $model->file_name;
            $oldFileName = $model->title;        

            if ($model->load(Yii::$app->request->post())) {

                // process uploaded image file instance
                $image = $model->uploadImage();

                // revert back if no valid file instance uploaded
                if ($image === false) {
                    $model->file_name = $oldAvatar;
                    $model->title = $oldFileName;
                }

                if ($model->save()) {
                    // upload only if valid uploaded file instance found
                    if ($image !== false) { // delete old and overwrite
                        file_exists($oldFile) ? unlink($oldFile) : '' ;
                        $path = $model->getImageFile();
                        $image->saveAs($path);
                    }
                    return $this->redirect(['product/view', 'id' => $model->product_id]);
                } 
                else {
                    // error in saving model
                }            

            } 
            else {
                return $this->render('update', [
                    'model' => $model,
                    'productList'=>$productList

                ]);
            }
        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }  
    }

    /**
     * Deletes an existing ProductImage model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        if(Yii::$app->user->can('delete-product')){
            $model              = $this->findModel($id);
            $product_id         = $model->product_id;
            // validate deletion and on failure process any exception 
            // e.g. display an error message 
            if ($model->delete()) {
                if (!$model->deleteImage()) {
                    Yii::$app->session->setFlash('error', 'Error deleting image');
                }
            }

            return $this->redirect(['product/view', 'id' => $product_id]);
        }
        else{
            Yii::$app->getSession()->setFlash('danger', ['message' => Yii::t('app', Helper::getAccessDenied())]);
            throw new ForbiddenHttpException;
        }          
    }

    /**
     * Finds the ProductImage model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return ProductImage the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = ProductImage::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

    public function actionCover($id,$title=null){

        $model = $this->findModel($id);
        $product = Product::find()->where(['id'=>$model->product_id])->one();
        
        try {

            //'https://'.Yii::$app->getRequest()->serverName.$photo->getImageUrl()
            $product->cover = $model->getImageUrl();

            if ($product->save()) {
                return $this->redirect(['product/view', 'id' => $model->product_id]);
            } 
            else {
                throw new Exception('Error set as cover!');
            }            

        } 
        catch (StaleObjectException $e) {
            throw new StaleObjectException('The object being updated is outdated.');
        }             
    
    } 
}
