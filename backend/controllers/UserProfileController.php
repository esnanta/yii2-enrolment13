<?php

namespace backend\controllers;

use common\models\UserProfile;
use common\validators\UploadRules;
use Intervention\Image\ImageManager;
use trntv\filekit\actions\DeleteAction;
use trntv\filekit\actions\UploadAction;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\BadRequestHttpException;
use yii\web\Controller;
use yii\web\ForbiddenHttpException;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class UserProfileController extends Controller
{
    private const PROFILE_FIELDS = ['firstname', 'middlename', 'lastname', 'gender', 'locale'];

    public function behaviors(): array
    {
        return [
            'profileAccess' => [
                'class' => AccessControl::class,
                'rules' => [['allow' => true, 'roles' => ['loginToBackend']]],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'index' => ['GET', 'HEAD', 'POST'],
                    'avatar-upload' => ['POST'],
                    'avatar-delete' => ['DELETE'],
                ],
            ],
        ];
    }

    public function actions(): array
    {
        $rules = UploadRules::images();
        $rules[0]['maxSize'] = 5_000_000;

        return [
            'avatar-upload' => [
                'class' => UploadAction::class,
                'deleteRoute' => 'avatar-delete',
                'disableCsrf' => false,
                'sessionKey' => $this->avatarSessionKey(),
                'validationRules' => $rules,
                'on afterSave' => static function ($event): void {
                    $filesystem = $event->filesystem;
                    $image = ImageManager::gd()->read($filesystem->read($event->path))->cover(215, 215);
                    $filesystem->write($event->path, (string) $image->encode());
                },
            ],
            'avatar-delete' => [
                'class' => DeleteAction::class,
                'sessionKey' => $this->avatarSessionKey(),
                'on afterDelete' => fn ($event) => $this->forgetAvatar($event->path),
            ],
        ];
    }

    public function beforeAction($action): bool
    {
        if (!parent::beforeAction($action)) {
            return false;
        }

        if ($action->id === 'avatar-upload' && Yii::$app->request->get('upload-path') !== null) {
            throw new BadRequestHttpException();
        }
        if ($action->id === 'avatar-delete') {
            $path = Yii::$app->request->get('path');
            if (!is_string($path) || UserProfile::find()->where(['avatar_path' => $path])->exists()) {
                throw new ForbiddenHttpException();
            }
        }

        return true;
    }

    public function actionIndex(): string|Response
    {
        $model = Yii::$app->user->identity->userProfile;
        if ($model === null) {
            throw new NotFoundHttpException(Yii::t('backend', 'The profile was not found.'));
        }

        $request = Yii::$app->request;
        $input = $request->post($model->formName());
        if ($request->isPost && is_array($input)) {
            $previousLocale = $model->locale;
            $model->setAttributes(array_intersect_key($input, array_flip(self::PROFILE_FIELDS)));
            if (array_key_exists('picture', $input)) {
                $this->setPicture($model, $input['picture']);
            }

            if ($model->save()) {
                if ($model->avatar_path !== null) {
                    $this->forgetAvatar($model->avatar_path);
                }
                if ($previousLocale !== $model->locale) {
                    Yii::$app->session->setFlash('forceUpdateLocale', true);
                }
                Yii::$app->session->setFlash('alert', [
                    'options' => ['class' => 'alert-success'],
                    'body' => Yii::t('backend', 'Your profile has been successfully saved', [], $model->locale),
                ]);
                return $this->refresh();
            }
        }

        return $this->render('/sign-in/profile', ['model' => $model]);
    }

    private function setPicture(UserProfile $model, mixed $picture): void
    {
        if ($picture === '' || $picture === null) {
            $model->picture = null;
            return;
        }

        $path = is_array($picture) ? ($picture['path'] ?? null) : null;
        if (!is_string($path) || $path === '') {
            throw new BadRequestHttpException(Yii::t('backend', 'Invalid profile picture.'));
        }
        if ($path === $model->avatar_path) {
            return;
        }

        $storage = Yii::$app->fileStorage;
        if (!in_array($path, Yii::$app->session->get($this->avatarSessionKey(), []), true)
            || !$storage->getFilesystem()->fileExists($path)
            || UserProfile::find()->where(['avatar_path' => $path])->exists()) {
            throw new BadRequestHttpException(Yii::t('backend', 'Invalid profile picture.'));
        }

        $model->picture = ['path' => $path, 'base_url' => $storage->baseUrl];
    }

    private function avatarSessionKey(): string
    {
        return '_profileAvatars_' . Yii::$app->user->id;
    }

    private function forgetAvatar(string $path): void
    {
        $key = $this->avatarSessionKey();
        Yii::$app->session->set($key, array_values(array_diff(Yii::$app->session->get($key, []), [$path])));
    }
}
