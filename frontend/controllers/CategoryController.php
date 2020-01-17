<?php

namespace frontend\controllers;

use Yii;
use yii\web\Controller;

use backend\models\BlogSearch;
use backend\models\Lookup;

/**
 * CategoryController implements the CRUD actions for Category model.
 */
class CategoryController extends Controller
{
//    public $layout = "/column2_blog";

    public function actionTimeLine() {

        $searchModel = new BlogSearch;
        $dataProvider = $searchModel->search(Yii::$app->request->getQueryParams());
        $dataProvider->query->andWhere('publish_status = ' . Lookup::getId(Yii::$app->params['LookupToken_Publish']));
        $dataProvider->query->andWhere('tx_category.time_line = ' . Lookup::getId(Yii::$app->params['LookupToken_YES']));

        $dataProvider->pagination->pageSize = 10;
        $dataProvider->setSort([
            'defaultOrder' => [
                'create_time' => SORT_DESC,
            ]
        ]);

        if (Yii::$app->request->get('tag')) {
            $dataProvider->query->andFilterWhere([
                'like', 'tags', Yii::$app->request->get('tag'),
            ]);
        }

        return $this->render('timeline', [
                    'dataProvider' => $dataProvider,
                    'searchModel' => $searchModel
        ]);
    }

}
