<?php
namespace frontend\controllers;

use Yii;
use yii\web\Controller;
use yii\filters\AccessControl;
use common\models\Profile;

class ProfileController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'], // Только для авторизованных пользователей
                    ],
                ],
            ],
        ];
    }

    // Просмотр профиля: /profile/index
    public function actionIndex()
    {
        $model = $this->findProfile();
        return $this->render('index', ['model' => $model]);
    }

    // Редактирование профиля: /profile/update
    public function actionUpdate()
    {
        $model = $this->findProfile();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Профиль успешно обновлен.');
            return $this->redirect(['index']);
        }

        return $this->render('update', ['model' => $model]);
    }

    // Вспомогательный метод поиска профиля текущего юзера
    protected function findProfile()
    {
        $userId = Yii::$app->user->id;
        $profile = Profile::findOne($userId);

        // На случай, если юзер был создан до появления таблицы profile
        if (!$profile) {
            $profile = new Profile(['user_id' => $userId]);
            $profile->save(false);
        }

        return $profile;
    }
}