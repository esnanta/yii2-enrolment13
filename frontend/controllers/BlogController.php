<?php

namespace frontend\controllers;

use common\models\Author;
use common\models\Blog;
use common\models\BlogSearch;
use common\models\Category;
use Yii;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * BlogController implements the CRUD actions for Blog model.
 */
class BlogController extends Controller
{

    public $layout = "/column2_blog";
    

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

    
    public function actions() {

        return [
            'browse-images' => [
                'class' => 'backend\editor\BrowseAction',
                'quality' => 80,
                'maxWidth' => 800,
                'maxHeight' => 800,
                'useHash' => true,
                'url' => '@web/uploads/blog/',
                'path' => '@backend/web/uploads/blog/',
            ],
            'upload-images' => [
                'class' => 'backend\editor\UploadAction',
                'quality' => 80,
                'maxWidth' => 800,
                'maxHeight' => 800,
                'useHash' => true,
                'url' => '@web/uploads/blog/',
                'path' => '@backend/web/uploads/blog/',
            ],
        ];
    }
    
    public function actionIndex()
    {

        $searchModel = new BlogSearch;
        $dataProvider = $searchModel->search(Yii::$app->request->getQueryParams());
        $dataProvider->query->andWhere('publish_status = '.Blog::PUBLISH_STATUS_YES);
        $dataProvider->pagination->pageSize = 10;
        $dataProvider->setSort([
            'defaultOrder' => [
                'created_at' => SORT_DESC,
            ]            
        ]);        

        if(Yii::$app->request->get('tag')){
            $dataProvider->query->andFilterWhere([
                    'like', 'tags', Yii::$app->request->get('tag'),
            ]);
        }          
        
        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'searchModel'=>$searchModel
        ]);
    }

    public function actionTimeLine()
    {

        $searchModel = new BlogSearch;
        $dataProvider = $searchModel->search(Yii::$app->request->getQueryParams());
        $dataProvider->query->andWhere('publish_status = '.Blog::PUBLISH_STATUS_YES);
        $dataProvider->query->andWhere('tx_category.time_line = '.Category::TIME_LINE_YES);
        
        $dataProvider->pagination->pageSize = 10;
        $dataProvider->setSort([
            'defaultOrder' => [
                'created_at' => SORT_DESC,
            ]            
        ]);        

        if(Yii::$app->request->get('tag')){
            $dataProvider->query->andFilterWhere([
                    'like', 'tags', Yii::$app->request->get('tag'),
            ]);
        }          
        
        return $this->render('timeline', [
            'dataProvider' => $dataProvider,
            'searchModel'=>$searchModel
        ]);
    }
    
    
    /**
     * Displays a single Blog model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id,$title=null)
    {
        $model = $this->findModel($id);

        $authorList     = ArrayHelper::map(Author::find()->asArray()->all(), 'id','title');
        $categoryList   = ArrayHelper::map(Category::find()->asArray()->all(), 'id','title');
        $publishList    = Blog::getArrayPublishStatus();
        $pinnedList     = Blog::getArrayPinnedStatus();
        
        $model->view_counter = $model->view_counter+1;
        $model->save();
        
        return $this->render('view', [
            'model' => $model,
            'authorList'=>$authorList,
            'categoryList'=>$categoryList,
            'publishList'=>$publishList,
            'pinnedList'=>$pinnedList,            
        ]);       
        
    }

    /**
     * Finds the Blog model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return \common\models\Blog the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Blog::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
