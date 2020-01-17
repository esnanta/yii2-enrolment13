<?php

namespace frontend\controllers;

use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\widgets\ActiveForm;
use backend\models\Blog;
use backend\models\BlogSearch;
use backend\models\Tag;
use backend\models\Lookup;
use backend\models\Category;
use backend\models\Author;
use backend\models\Comment;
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
        $dataProvider->query->andWhere('publish_status = '.Lookup::getId(Yii::$app->params['LookupToken_Publish']));
        $dataProvider->pagination->pageSize = 10;
        $dataProvider->setSort([
            'defaultOrder' => [
                'create_time' => SORT_DESC,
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
        $dataProvider->query->andWhere('publish_status = '.Lookup::getId(Yii::$app->params['LookupToken_Publish']));
        $dataProvider->query->andWhere('tx_category.time_line = '.Lookup::getId(Yii::$app->params['LookupToken_YES']));
        
        $dataProvider->pagination->pageSize = 10;
        $dataProvider->setSort([
            'defaultOrder' => [
                'create_time' => SORT_DESC,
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
    public function actionView($id)
    {
        $model = $this->findModel($id);

        $authorList     =ArrayHelper::map(Author::find()->asArray()->all(), 'id','title');
        $categoryList   =ArrayHelper::map(Category::find()->asArray()->all(), 'id','title');
        $publishList    =ArrayHelper::map(Lookup::find()->where(['category' => Yii::$app->params['LookupCategory_DraftPublish']])->asArray()->all(), 'id','title');
        $pinnedList     =ArrayHelper::map(Lookup::find()->where(['category' => Yii::$app->params['LookupCategory_YesNo']])->asArray()->all(), 'id','title');
        
        
        $commentQuery = Comment::find()->where(['blog_id' => $model->id, 'publish_status' => Lookup::getId(Yii::$app->params['LookupToken_Draft'])]);

        $commentProvider = new ActiveDataProvider([
            'query' => $commentQuery,
            'pagination' => [
                'pageSize' => 1,
            ],
            'sort' => [
                'defaultOrder' => [
                    'create_time' => SORT_DESC,
                ]
            ],
        ]);      
        
        $comment = $this->newComment($model);        
        
        $model->view_counter = $model->view_counter+1;
        $model->save();
        return $this->render('view', [
            'model' => $model,
            'comment' => $comment,                
            'commentProvider' => $commentProvider,      
            'authorList'=>$authorList,
            'categoryList'=>$categoryList,
            'publishList'=>$publishList,
            'pinnedList'=>$pinnedList,            
        ]);       
        
    }

    protected function newComment($blog)
    {
        $comment = new Comment;
        if(isset($_POST['ajax']) && $_POST['ajax']==='comment-form')
        {
            echo ActiveForm::validate($comment);
            Yii::app()->end();
        }

        if(Yii::$app->request->post('Comment'))
        {
            $comment->load(Yii::$app->request->post());
            if($blog->addComment($comment))
            {
                if($comment->publish_status == Lookup::getId(Yii::$app->params['LookupToken_Draft'])){
//                    Yii::$app->getSession()->setFlash('msg', 'Comment saved. Thank you');
                    //http://www.yiiframework.com/wiki/798/use-kartik-growl-with-yii2-flash-messages/
                    
                    Yii::$app->getSession()->setFlash('msg', [
                        'type' => 'success',
                        'icon' => 'fa fa-users',
                        'message' => 'My Message',
                        'title' => 'My Title',
                    ]);                    
                    
                    return $this->refresh();
                }
            }
            else
            {
                Yii::$app->session->setFlash('msg', '
                    <div class="alert alert-danger alert-dismissable">
                    <button aria-hidden="true" data-dismiss="alert" class="close" type="button">×</button>
                    <strong>Validation error! </strong> Save Comment failed. Please try again.</div>'
                 );
               
                return $this->redirect(['view', 'id' => $blog->id]);
            }
            die();
        }
        return $comment;
    }    
    
    

    /**
     * Finds the Blog model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return Blog the loaded model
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
