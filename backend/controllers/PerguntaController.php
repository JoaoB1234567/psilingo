<?php

namespace backend\controllers;

use common\models\Pergunta;
use common\models\Resposta;
use common\models\Tema;
use Yii;
use yii\data\ActiveDataProvider;
use yii\db\Exception as DbException;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class PerguntaController extends Controller
{
    public function behaviors()
    {
        return [
            'access' => [
                'class' => \yii\filters\AccessControl::class,
                'rules' => [
                    ['allow' => true, 'actions' => ['index', 'view'], 'roles' => ['viewExercises']],
                    ['allow' => true, 'actions' => ['create'], 'roles' => ['createExercise']],
                    ['allow' => true, 'actions' => ['update'], 'roles' => ['updateExercise']],
                    ['allow' => true, 'actions' => ['delete'], 'roles' => ['deleteExercise']],
                ],
            ],
            'verbs' => [
                'class' => \yii\filters\VerbFilter::class,
                'actions' => ['delete' => ['POST']],
            ],
        ];
    }

    public function actionIndex()
    {
        return $this->render('index', [
            'dataProvider' => new ActiveDataProvider([
                'query' => Pergunta::find()->with(['tema', 'respostas']),
            ]),
        ]);
    }

    public function actionView($id)
    {
        return $this->render('view', ['model' => $this->findModel($id)]);
    }

    public function actionCreate()
    {
        $model = new Pergunta();
        $answerTexts = [''];

        if ($model->load(Yii::$app->request->post())) {
            $answerTexts = Yii::$app->request->post('respostas', ['']);
            if ($this->saveQuestionAndAnswers($model, $answerTexts)) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('create', [
            'model' => $model,
            'answerTexts' => $answerTexts,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $answerTexts = array_map(
            static fn (Resposta $r) => $r->resposta,
            $model->respostas
        );

        if ($model->load(Yii::$app->request->post())) {
            $answerTexts = Yii::$app->request->post('respostas', []);
            if ($this->saveQuestionAndAnswers($model, $answerTexts)) {
                return $this->redirect(['view', 'id' => $model->id]);
            }
        }

        return $this->render('update', [
            'model' => $model,
            'answerTexts' => $answerTexts,
        ]);
    }

    private function saveQuestionAndAnswers(Pergunta $model, array $answerTexts): bool
    {
        $answerTexts = array_values(array_filter(
            array_map(static fn ($value) => trim((string) $value), $answerTexts),
            static fn ($value) => $value !== ''
        ));

        if (!$answerTexts) {
            $model->addError('enunciado', 'Adicione pelo menos uma resposta.');
            return false;
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            if (!$model->save()) {
                $transaction->rollBack();
                return false;
            }

            // Atualiza respostas existentes para preservar IDs usados no histórico.
            $existingAnswers = Resposta::find()
                ->where(['pergunta_id' => $model->id])
                ->orderBy(['id' => SORT_ASC])
                ->all();

            foreach ($answerTexts as $index => $text) {
                $resposta = $existingAnswers[$index] ?? new Resposta();
                $resposta->pergunta_id = $model->id;
                $resposta->resposta = $text;
                if (!$resposta->save()) {
                    foreach ($resposta->getErrors() as $attributeErrors) {
                        foreach ($attributeErrors as $error) {
                            $model->addError('enunciado', $error);
                        }
                    }
                    $transaction->rollBack();
                    return false;
                }
            }

            // Só elimina respostas excedentes que não estejam ligadas a exercícios realizados.
            foreach (array_slice($existingAnswers, count($answerTexts)) as $obsoleteAnswer) {
                if ($obsoleteAnswer->getExercicioRealizados()->exists()) {
                    $model->addError('enunciado', 'Uma resposta removida está associada ao histórico de exercícios e não pode ser eliminada.');
                    $transaction->rollBack();
                    return false;
                }
                $obsoleteAnswer->delete();
            }

            $transaction->commit();
            return true;
        } catch (\Throwable $e) {
            $transaction->rollBack();
            Yii::error($e->getMessage(), __METHOD__);
            $model->addError('enunciado', 'Não foi possível guardar a pergunta e as respostas.');
            return false;
        }
    }

    public function actionDelete($id)
    {
        $this->findModel($id)->delete();
        return $this->redirect(['index']);
    }

    protected function findModel($id): Pergunta
    {
        $model = Pergunta::find()->with(['tema', 'respostas'])->where(['id' => $id])->one();
        if ($model !== null) {
            return $model;
        }
        throw new NotFoundHttpException('A pergunta solicitada não existe.');
    }
}
