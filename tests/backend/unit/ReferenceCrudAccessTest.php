<?php

namespace tests\backend\unit;

use backend\controllers\ReligionController;
use Codeception\Test\Unit;
use common\base\BaseActiveRecord;
use common\base\BaseController;
use Yii;
use yii\base\Action;
use yii\web\BadRequestHttpException;
use yii\web\ConflictHttpException;
use yii\web\ForbiddenHttpException;
use yii\web\MethodNotAllowedHttpException;
use yii\web\Request;
use yii\web\User;

class ReferenceCrudAccessTest extends Unit
{
    public function testReferenceIndexBuildsAProviderForItsOwnReadPermission(): void
    {
        $original = Yii::$app->getComponents()['user'];
        Yii::$app->set('user', new class ([
            'identityClass' => \common\models\User::class,
            'enableSession' => false,
        ]) extends User {
            public function getIsGuest()
            {
                return false;
            }

            public function can($permissionName, $params = [], $allowCaching = true)
            {
                return $permissionName === 'religion.index';
            }
        });
        try {
            $controller = new class ('religion', Yii::$app) extends ReligionController {
                public array $viewParams = [];

                public function render($view, $params = [])
                {
                    $this->viewParams = $params;
                    return $view;
                }
            };
            $this->assertSame('index', $controller->actionIndex());
            $this->assertInstanceOf(\common\models\query\ReligionQuery::class, $controller->viewParams['dataProvider']->query);
        } finally {
            Yii::$app->set('user', $original);
        }
    }

    public function testReferenceUpdateRejectsAUserWithoutPermissionBeforeLoadingTheRecord(): void
    {
        $original = Yii::$app->getComponents()['user'];
        Yii::$app->set('user', new class ([
            'identityClass' => \common\models\User::class,
            'enableSession' => false,
        ]) extends User {
            public function getIsGuest()
            {
                return false;
            }

            public function can($permissionName, $params = [], $allowCaching = true)
            {
                return false;
            }
        });
        $wasActive = Yii::$app->db->getIsActive();
        try {
            $controller = new ReligionController('religion', Yii::$app);
            $controller->actionUpdate(1);
            $this->fail('Expected update permission to be required.');
        } catch (ForbiddenHttpException $e) {
            $this->assertSame(403, $e->statusCode);
            $this->assertSame($wasActive, Yii::$app->db->getIsActive());
        } finally {
            Yii::$app->set('user', $original);
        }
    }

    public function testReferenceDeleteRejectsGet(): void
    {
        $original = Yii::$app->getRequest();
        Yii::$app->set('request', new class extends Request {
            public function getMethod()
            {
                return 'GET';
            }
        });
        try {
            $controller = new ReligionController('religion', Yii::$app);
            $controller->beforeAction(new Action('delete', $controller));
            $this->fail('Expected reference deletion to require POST.');
        } catch (MethodNotAllowedHttpException $e) {
            $this->assertSame(405, $e->statusCode);
            $this->assertSame('POST', Yii::$app->getResponse()->headers->get('Allow'));
        } finally {
            Yii::$app->getResponse()->headers->remove('Allow');
            Yii::$app->set('request', $original);
        }
    }

    public function testVersionedFormRequiresTheSubmittedVersionToMatch(): void
    {
        $controller = new class ('version-probe', Yii::$app) extends BaseController {
            public function submittedVersion(BaseActiveRecord $model, mixed $version): int
            {
                return $this->requireExpectedVersion($model, $version);
            }
        };
        $record = new class extends BaseActiveRecord {
            public function attributes(): array
            {
                return ['id', 'verlock'];
            }
        };
        $record->verlock = 5;
        $record->setOldAttributes(['id' => 9, 'verlock' => 5]);

        $this->assertSame(5, $controller->submittedVersion($record, '5'));
        foreach ([[null, BadRequestHttpException::class], [['5'], BadRequestHttpException::class],
            ['4', ConflictHttpException::class]] as [$value, $expected]) {
            try {
                $controller->submittedVersion($record, $value);
                $this->fail('Expected a version error.');
            } catch (BadRequestHttpException | ConflictHttpException $e) {
                $this->assertInstanceOf($expected, $e);
                $this->assertSame(5, $record->verlock);
            }
        }
    }
}
