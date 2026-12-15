<?php

declare(strict_types=1);

namespace frontend\controllers;

use common\models\Lingua;
use common\models\LinguaHasUtilizador;
use common\models\Utilizador;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class LinguaController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'actions' => ['index', 'view'],
                        'allow' => true,
                        'roles' => ['?', '@'],
                    ],
                    [
                        'actions' => ['inscrever', 'conteudos', 'minhas'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'inscrever' => ['post'],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        return $this->render('index', [
            'linguas' => Lingua::find()
                ->with(['nivelHasLinguas.nivel', 'temas'])
                ->orderBy(['nome' => SORT_ASC])
                ->all(),
            'mineOnly' => false,
        ]);
    }

    public function actionMinhas(): string
    {
        $utilizador = $this->findCurrentUtilizador();
        $linguas = $utilizador === null
            ? []
            : Lingua::find()
                ->innerJoinWith(['linguaHasUtilizadors inscricoes'])
                ->where(['inscricoes.utilizador_id' => $utilizador->id])
                ->with(['nivelHasLinguas.nivel', 'temas'])
                ->orderBy(['nome' => SORT_ASC])
                ->all();

        return $this->render('index', [
            'linguas' => $linguas,
            'mineOnly' => true,
        ]);
    }

    public function actionView($id): string
    {
        $lingua = $this->findLingua($id);

        return $this->render('view', [
            'lingua' => $lingua,
            'inscrita' => $this->isCurrentUserEnrolled($lingua->id),
        ]);
    }

    public function actionInscrever($id): Response
    {
        $lingua = $this->findLingua($id);
        $utilizador = $this->findOrCreateCurrentUtilizador();

        if ($utilizador === null) {
            Yii::$app->session->setFlash('error', 'Não foi possível criar o perfil do utilizador.');
            return $this->redirect(['view', 'id' => $lingua->id]);
        }

        $inscricao = LinguaHasUtilizador::findOne([
            'lingua_id' => $lingua->id,
            'utilizador_id' => $utilizador->id,
        ]);

        if ($inscricao === null) {
            $inscricao = new LinguaHasUtilizador([
                'lingua_id' => $lingua->id,
                'utilizador_id' => $utilizador->id,
                'data_inscricao' => date('Y-m-d H:i:s'),
            ]);

            if (!$inscricao->save()) {
                Yii::$app->session->setFlash('error', 'Não foi possível concluir a inscrição.');
                return $this->redirect(['view', 'id' => $lingua->id]);
            }

            Yii::$app->session->setFlash('success', 'Inscrição efetuada com sucesso.');
        } else {
            Yii::$app->session->setFlash('info', 'Já estás inscrito nesta língua.');
        }

        return $this->redirect(['conteudos', 'id' => $lingua->id]);
    }

    public function actionConteudos($id): string|Response
    {
        $lingua = Lingua::find()
            ->with(['nivelHasLinguas.nivel', 'temas.perguntas.respostas'])
            ->where(['id' => (int) $id])
            ->one();

        if ($lingua === null) {
            throw new NotFoundHttpException('A língua solicitada não existe.');
        }

        if (!$this->isCurrentUserEnrolled($lingua->id)) {
            Yii::$app->session->setFlash('warning', 'Inscreve-te nesta língua para aceder aos conteúdos.');
            return $this->redirect(['view', 'id' => $lingua->id]);
        }

        return $this->render('conteudos', [
            'lingua' => $lingua,
        ]);
    }

    private function findLingua($id): Lingua
    {
        $lingua = Lingua::find()
            ->with(['nivelHasLinguas.nivel', 'temas'])
            ->where(['id' => (int) $id])
            ->one();

        if ($lingua === null) {
            throw new NotFoundHttpException('A língua solicitada não existe.');
        }

        return $lingua;
    }

    private function isCurrentUserEnrolled(int $linguaId): bool
    {
        $utilizador = $this->findCurrentUtilizador();

        return $utilizador !== null && LinguaHasUtilizador::find()
            ->where([
                'lingua_id' => $linguaId,
                'utilizador_id' => $utilizador->id,
            ])
            ->exists();
    }

    private function findCurrentUtilizador(): ?Utilizador
    {
        if (Yii::$app->user->isGuest) {
            return null;
        }

        return Utilizador::findOne(['user_id' => (int) Yii::$app->user->id]);
    }

    private function findOrCreateCurrentUtilizador(): ?Utilizador
    {
        $utilizador = $this->findCurrentUtilizador();
        if ($utilizador !== null) {
            return $utilizador;
        }

        $user = Yii::$app->user->identity;
        if ($user === null) {
            return null;
        }

        $utilizador = new Utilizador([
            'user_id' => (int) $user->id,
            'nome' => (string) $user->username,
            'email' => (string) $user->email,
            'password' => (string) $user->password_hash,
        ]);

        return $utilizador->save() ? $utilizador : null;
    }
}
