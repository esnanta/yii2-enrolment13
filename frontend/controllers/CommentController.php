<?php

namespace frontend\controllers;

use Yii;
use backend\models\Comment;
use backend\models\CommentSearch;
use backend\models\Lookup;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper; // load classes

/**
 * CommentController implements the CRUD actions for Comment model.
 */
class CommentController extends Controller
{
    
    public $layout = "/column1_comment";
    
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
     * Lists all Comment models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new CommentSearch;
        $dataProvider = $searchModel->search(Yii::$app->request->getQueryParams());

        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'searchModel' => $searchModel,
        ]);
    }

    /**
     * Displays a single Comment model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $model = $this->findModel($id);
        $publishList = ArrayHelper::map(Lookup::find()->where(['category' => Yii::$app->params['LookupCategory_Publish']])->asArray()->all(), 'lookup_id','title');
        
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('view', [
                'model' => $model,
                'publishList'=>$publishList
            ]);
        }
    }

    /**
     * Creates a new Comment model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new Comment;
        $publishList = ArrayHelper::map(Lookup::find()->where(['category' => Yii::$app->params['LookupCategory_Approval']])->asArray()->all(), 'lookup_id','title');
        
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['/blog/view', 'id' => $model->blog_id]);
        } else {
            return $this->render('create', [
                'model' => $model,
                'publishList'=>$publishList
            ]);
        }
    }

    /**
     * Updates an existing Comment model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $publishList = ArrayHelper::map(Lookup::find()->where(['category' => Yii::$app->params['LookupCategory_Approval']])->asArray()->all(), 'lookup_id','title');
        
        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        } else {
            return $this->render('update', [
                'model' => $model,
                'publishList'=>$publishList
            ]);
        }
    }

    /**
     * Deletes an existing Comment model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Comment model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Comment the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Comment::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
