<?php

declare(strict_types=1);

namespace frontend\controllers;

use common\models\ExercicioRealizado;
use common\models\Lingua;
use common\models\LinguaHasUtilizador;
use common\models\Nivel;
use common\models\Pergunta;
use common\models\Resposta;
use common\models\Tema;
use common\models\Utilizador;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\Response;

class LinguaController extends Controller
{
    private const PASS_MARK = 70;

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
                        'actions' => ['inscrever', 'quiz', 'conteudo-quiz', 'conteudos', 'minhas'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'inscrever' => ['get', 'post'],
                    'quiz' => ['get', 'post'],
                    'conteudo-quiz' => ['get', 'post'],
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

        return $this->render('index', ['linguas' => $linguas, 'mineOnly' => true]);
    }

    public function actionView($id): string
    {
        $lingua = $this->findLingua($id);

        return $this->render('view', [
            'lingua' => $lingua,
            'inscrita' => $this->isCurrentUserEnrolled($lingua->id),
        ]);
    }

    public function actionInscrever($id): string|Response
    {
        $lingua = $this->findLingua($id);
        $utilizador = $this->findOrCreateCurrentUtilizador();

        if ($utilizador === null) {
            Yii::$app->session->setFlash('error', 'Não foi possível criar o perfil do utilizador.');
            return $this->redirect(['view', 'id' => $lingua->id]);
        }

        $existing = LinguaHasUtilizador::findOne([
            'lingua_id' => $lingua->id,
            'utilizador_id' => $utilizador->id,
        ]);
        if ($existing !== null) {
            Yii::$app->session->setFlash('info', 'Já estás inscrito nesta língua.');
            return $this->redirect(['conteudos', 'id' => $lingua->id]);
        }

        $nivelId = Yii::$app->request->post('nivel_id');
        if (Yii::$app->request->isPost) {
            $nivel = Nivel::find()
                ->innerJoinWith('nivelHasLinguas nivelLinguas')
                ->where(['nivel.id' => (int) $nivelId, 'nivelLinguas.lingua_id' => $lingua->id])
                ->one();

            if ($nivel === null) {
                Yii::$app->session->setFlash('error', 'Seleciona um nível válido para esta língua.');
            } else {
                if ($nivel->nivel === 'A1') {
                    $inscricao = new LinguaHasUtilizador([
                        'lingua_id' => $lingua->id,
                        'utilizador_id' => $utilizador->id,
                        'nivel_id' => $nivel->id,
                        'data_inscricao' => date('Y-m-d H:i:s'),
                    ]);
                    if (!$inscricao->save()) {
                        Yii::$app->session->setFlash('error', 'Não foi possível concluir a inscrição.');
                        return $this->redirect(['inscrever', 'id' => $lingua->id]);
                    }
                    Yii::$app->session->setFlash('success', 'Inscrição efetuada. Como escolheste A1, podes começar diretamente pelos conteúdos.');
                    return $this->redirect(['conteudos', 'id' => $lingua->id]);
                }

                Yii::$app->session->set('psilingo.inscricao.lingua_id', $lingua->id);
                Yii::$app->session->set('psilingo.inscricao.nivel_id', $nivel->id);
                return $this->redirect(['quiz', 'id' => $lingua->id]);
            }
        }

        $niveis = ArrayHelper::map(
            array_map(static fn ($associacao) => $associacao->nivel, $lingua->nivelHasLinguas),
            'id',
            'nivel'
        );

        return $this->render('inscrever', [
            'lingua' => $lingua,
            'niveis' => $niveis,
            'nivelId' => (int) $nivelId,
        ]);
    }

    public function actionQuiz($id): string|Response
    {
        $lingua = $this->findLingua($id);
        $nivelId = (int) Yii::$app->session->get('psilingo.inscricao.nivel_id');
        $sessionLinguaId = (int) Yii::$app->session->get('psilingo.inscricao.lingua_id');

        if ($sessionLinguaId !== $lingua->id || $nivelId <= 0) {
            Yii::$app->session->setFlash('warning', 'Escolhe primeiro o nível em que te encontras.');
            return $this->redirect(['inscrever', 'id' => $lingua->id]);
        }

        $nivel = Nivel::findOne($nivelId);
        $perguntas = Pergunta::find()
            ->joinWith(['tema tema'])
            ->where(['tema.lingua_id' => $lingua->id, 'tema.nivel_id' => $nivelId])
            ->with('respostas')
            ->orderBy(['pergunta.id' => SORT_ASC])
            ->all();
        shuffle($perguntas);
        $perguntas = array_slice($perguntas, 0, min(10, count($perguntas)));

        if ($perguntas === []) {
            Yii::$app->session->setFlash('error', 'Ainda não existe um teste disponível para este nível.');
            return $this->redirect(['inscrever', 'id' => $lingua->id]);
        }

        $choices = $this->buildChoices($perguntas, $lingua->id);
        $score = null;
        if (Yii::$app->request->isPost) {
            $answers = Yii::$app->request->post('respostas', []);
            $score = 0;
            $utilizador = $this->findOrCreateCurrentUtilizador();
            $transaction = Yii::$app->db->beginTransaction();

            try {
                foreach ($perguntas as $pergunta) {
                    $answer = $this->normaliseAnswer((string) ($answers[$pergunta->id] ?? ''));
                    $correct = $pergunta->respostas[0] ?? null;
                    if ($correct !== null && $answer !== '' && $answer === $this->normaliseAnswer($correct->resposta)) {
                        $score++;
                        if ($utilizador !== null) {
                            $history = new ExercicioRealizado([
                                'resposta_id' => $correct->id,
                                'utilizador_id' => $utilizador->id,
                                'pergunta_id' => $pergunta->id,
                                'data_realizacao' => date('Y-m-d H:i:s'),
                            ]);
                            if (!$history->save()) {
                                throw new \RuntimeException('Não foi possível guardar o histórico do teste.');
                            }
                        }
                    }
                }

                $total = count($perguntas);
                $percentagem = (int) round(($score / $total) * 100);
                $apto = $percentagem >= self::PASS_MARK;
                if (!$apto) {
                    $transaction->commit();
                    Yii::$app->session->setFlash('error', sprintf('Obtiveste %d%%. Precisas de pelo menos %d%% para te inscreveres. Podes tentar novamente.', $percentagem, self::PASS_MARK));
                    return $this->render('quiz', compact('lingua', 'nivel', 'perguntas', 'choices', 'score'));
                }

                $inscricao = new LinguaHasUtilizador([
                    'lingua_id' => $lingua->id,
                    'utilizador_id' => $utilizador->id,
                    'nivel_id' => $nivelId,
                    'data_inscricao' => date('Y-m-d H:i:s'),
                    'teste_score' => $score,
                    'teste_total' => $total,
                    'teste_apto' => true,
                    'teste_realizado_em' => date('Y-m-d H:i:s'),
                ]);
                if (!$inscricao->save()) {
                    throw new \RuntimeException('Não foi possível concluir a inscrição.');
                }

                $transaction->commit();
                Yii::$app->session->remove('psilingo.inscricao.lingua_id');
                Yii::$app->session->remove('psilingo.inscricao.nivel_id');
                Yii::$app->session->setFlash('success', 'Inscrição efetuada com sucesso. Bem-vindo aos conteúdos da língua!');
                return $this->redirect(['conteudos', 'id' => $lingua->id]);
            } catch (\Throwable $exception) {
                $transaction->rollBack();
                Yii::error($exception->getMessage(), __METHOD__);
                Yii::$app->session->setFlash('error', 'Não foi possível guardar o resultado do teste. Tenta novamente.');
            }
        }

        return $this->render('quiz', compact('lingua', 'nivel', 'perguntas', 'choices', 'score'));
    }

    public function actionConteudoQuiz($id, $tema_id): string|Response
    {
        $lingua = $this->findLingua($id);
        if (!$this->isCurrentUserEnrolled($lingua->id)) {
            Yii::$app->session->setFlash('warning', 'Inscreve-te nesta língua para resolver os quizzes.');
            return $this->redirect(['view', 'id' => $lingua->id]);
        }

        $tema = Tema::find()->where(['id' => (int) $tema_id, 'lingua_id' => $lingua->id])->with('perguntas.respostas')->one();
        if ($tema === null) {
            throw new NotFoundHttpException('O tema solicitado não existe.');
        }
        $perguntas = $tema->perguntas;
        shuffle($perguntas);
        $perguntas = array_slice($perguntas, 0, min(10, count($perguntas)));
        if ($perguntas === []) {
            Yii::$app->session->setFlash('info', 'Ainda não existem perguntas neste tema.');
            return $this->redirect(['conteudos', 'id' => $lingua->id]);
        }

        $choices = $this->buildChoices($perguntas, $lingua->id);
        $score = null;
        if (Yii::$app->request->isPost) {
            $answers = Yii::$app->request->post('respostas', []);
            $score = 0;
            $utilizador = $this->findCurrentUtilizador();
            foreach ($perguntas as $pergunta) {
                $correct = $pergunta->respostas[0] ?? null;
                $answer = $this->normaliseAnswer((string) ($answers[$pergunta->id] ?? ''));
                if ($correct !== null && $answer !== '' && $answer === $this->normaliseAnswer($correct->resposta)) {
                    $score++;
                    if ($utilizador !== null) {
                        (new ExercicioRealizado([
                            'resposta_id' => $correct->id,
                            'utilizador_id' => $utilizador->id,
                            'pergunta_id' => $pergunta->id,
                            'data_realizacao' => date('Y-m-d H:i:s'),
                        ]))->save();
                    }
                }
            }
            Yii::$app->session->setFlash('success', sprintf('Resultado: %d de %d respostas corretas.', $score, count($perguntas)));
        }

        return $this->render('conteudo-quiz', compact('lingua', 'tema', 'perguntas', 'choices', 'score'));
    }

    public function actionConteudos($id): string|Response
    {
        $lingua = Lingua::find()
            ->with(['nivelHasLinguas.nivel', 'temas.nivel'])
            ->where(['id' => (int) $id])
            ->one();

        if ($lingua === null) {
            throw new NotFoundHttpException('A língua solicitada não existe.');
        }

        if (!$this->isCurrentUserEnrolled($lingua->id)) {
            Yii::$app->session->setFlash('warning', 'Inscreve-te nesta língua para aceder aos conteúdos.');
            return $this->redirect(['view', 'id' => $lingua->id]);
        }

        return $this->render('conteudos', ['lingua' => $lingua]);
    }

    private function findLingua($id): Lingua
    {
        $lingua = Lingua::find()->with(['nivelHasLinguas.nivel', 'temas'])->where(['id' => (int) $id])->one();
        if ($lingua === null) {
            throw new NotFoundHttpException('A língua solicitada não existe.');
        }
        return $lingua;
    }

    private function isCurrentUserEnrolled(int $linguaId): bool
    {
        $utilizador = $this->findCurrentUtilizador();
        return $utilizador !== null && LinguaHasUtilizador::find()->where([
            'lingua_id' => $linguaId,
            'utilizador_id' => $utilizador->id,
        ])->exists();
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

    private function buildChoices(array $perguntas, int $linguaId): array
    {
        $allAnswers = Resposta::find()->with(['pergunta.tema'])->all();
        $pool = [];
        foreach ($allAnswers as $answer) {
            $answerTema = $answer->pergunta?->tema;
            if ($answerTema === null || $answerTema->lingua_id !== $linguaId) {
                continue;
            }
            $pool[] = (string) $answer->resposta;
        }

        $choices = [];
        foreach ($perguntas as $pergunta) {
            $correct = $pergunta->respostas[0] ?? null;
            $correctText = $correct?->resposta;
            $wrong = array_values(array_unique(array_filter($pool, static fn (string $answer): bool => $answer !== $correctText)));
            shuffle($wrong);
            $options = array_slice($wrong, 0, 3);
            if ($correctText !== null) {
                $options[] = (string) $correctText;
            }
            shuffle($options);
            $choices[$pergunta->id] = $options;
        }

        return $choices;
    }

    private function normaliseAnswer(string $answer): string
    {
        $answer = mb_strtolower(trim($answer));
        $answer = preg_replace('/[[:punct:]]+/u', ' ', $answer) ?? $answer;
        return trim(preg_replace('/\s+/', ' ', $answer) ?? $answer);
    }
}
