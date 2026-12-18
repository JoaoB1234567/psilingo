<?php

namespace backend\controllers;

use common\models\Lingua;
use common\models\Utilizador;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * LinguaController implements the CRUD actions for Lingua model.
 */
class LinguaController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => \yii\filters\AccessControl::class,
                'rules' => [
                    // O acesso ao back-office já garante que o utilizador é
                    // administrador ou gestor de cursos. Não depender de
                    // permissões específicas evita bloquear instalações com
                    // RBAC antigo ou incompleto.
                    ['allow' => true, 'actions' => ['index', 'view', 'create', 'update', 'delete'], 'roles' => ['accessBackend']],
                ],
            ],
            'verbs' => [
                'class' => \yii\filters\VerbFilter::class,
                'actions' => ['delete' => ['POST']],
            ],
        ];
    }

    /**
     * Lists all Lingua models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $dataProvider = new ActiveDataProvider([
            'query' => Lingua::find(),
        ]);

        return $this->render('index', [
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Lingua model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Lingua model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Lingua();

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                $profile = $this->ensureCurrentUserProfile();
                if ($profile === null) {
                    $model->addError('criado_por', 'Não foi possível associar o utilizador autenticado.');
                } else {
                    $model->criado_por = $profile->id;
                }

                if (!$model->hasErrors() && $model->save()) {
                    return $this->redirect(['view', 'id' => $model->id]);
                }
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Garante o perfil aplicacional ligado à conta RBAC `user`.
     */
    protected function ensureCurrentUserProfile(): ?Utilizador
    {
        $user = Yii::$app->user->identity;
        if ($user === null) {
            return null;
        }

        $profile = Utilizador::findOne(['user_id' => $user->id]);
        if ($profile !== null) {
            return $profile;
        }

        $profile = new Utilizador([
            'user_id' => $user->id,
            'nome' => $user->username,
            'email' => $user->email,
            'password' => $user->password_hash,
        ]);

        return $profile->save() ? $profile : null;
    }

    /**
     * Updates an existing Lingua model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post())) {
            if ($model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Lingua model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the Lingua model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Lingua the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Lingua::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
