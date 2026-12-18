<?php

/** @var yii\web\View $this */
/** @var common\models\Lingua $lingua */
/** @var common\models\Nivel $nivel */
/** @var common\models\Pergunta[] $perguntas */
/** @var array<int, string[]> $choices */
/** @var int|null $score */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Teste de nível — ' . $lingua->nome;
$total = count($perguntas);
?>
<div class="lingua-quiz psilingo-home ps-language-page ps-duo-quiz">
    <div class="quiz-topbar mb-4">
        <?= Html::a('×', ['inscrever', 'id' => $lingua->id], ['class' => 'quiz-close', 'aria-label' => 'Sair do teste']) ?>
        <div class="quiz-progress" aria-label="Progresso do teste"><span style="width: 0%"></span></div>
        <span class="quiz-heart" aria-label="Teste de nível">♥</span>
    </div>

    <div class="quiz-intro mb-4">
        <p class="text-uppercase text-muted small fw-semibold mb-2">Teste de nível</p>
        <h1 class="mb-2"><?= Html::encode($lingua->nome) ?> · nível <?= Html::encode($nivel->nivel) ?></h1>
        <p class="text-muted mb-0">Confirma cada resposta para avançar. Precisamos de pelo menos 70% para validar a tua inscrição.</p>
    </div>

    <div class="ps-card ps-quiz-card">
        <?= Html::beginForm(Url::to(['quiz', 'id' => $lingua->id]), 'post', ['class' => 'duo-quiz-form']) ?>
            <?php foreach ($perguntas as $indice => $pergunta): ?>
                <?php $correctText = $pergunta->respostas[0]?->resposta ?? ''; ?>
                <section class="duo-question <?= $indice === 0 ? 'is-active' : '' ?>" data-correct="<?= Html::encode($correctText) ?>" data-index="<?= $indice ?>">
                    <div class="quiz-question-meta">Pergunta <?= $indice + 1 ?> de <?= $total ?> · <?= Html::encode($pergunta->tema?->nome ?? '') ?></div>
                    <h2 class="quiz-question-title"><?= Html::encode($pergunta->enunciado) ?></h2>
                    <div class="quiz-options" role="radiogroup" aria-label="Opções da pergunta <?= $indice + 1 ?>">
                        <?php foreach (($choices[$pergunta->id] ?? []) as $optionIndex => $option): ?>
                            <?php $optionId = 'question-' . $pergunta->id . '-option-' . $optionIndex; ?>
                            <label class="quiz-option" for="<?= Html::encode($optionId) ?>">
                                <input id="<?= Html::encode($optionId) ?>" type="radio" name="respostas[<?= $pergunta->id ?>]" value="<?= Html::encode($option) ?>">
                                <span class="quiz-option-letter"><?= chr(65 + $optionIndex) ?></span>
                                <span><?= Html::encode($option) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    <div class="quiz-feedback" aria-live="polite"></div>
                    <button type="button" class="btn ps-btn-primary quiz-confirm">Confirmar resposta</button>
                </section>
            <?php endforeach; ?>

            <div class="quiz-summary" aria-live="polite">
                <h2 class="h4 mb-3">Resultado das respostas</h2>
                <div class="quiz-summary-list"></div>
            </div>
            <div class="quiz-actions mt-4 pt-4 border-top">
                <button type="submit" class="btn ps-btn-primary btn-lg quiz-finish" disabled>Concluir teste</button>
                <?= Html::a('Escolher outro nível', ['inscrever', 'id' => $lingua->id], ['class' => 'btn btn-outline-secondary']) ?>
            </div>
        <?= Html::endForm() ?>
    </div>
</div>
<?php
$this->registerJs(<<<'JS'
(function () {
    const form = document.querySelector('.duo-quiz-form');
    if (!form) return;
    const questions = Array.from(form.querySelectorAll('.duo-question'));
    const progress = document.querySelector('.quiz-progress span');
    const summary = form.querySelector('.quiz-summary');
    const summaryList = form.querySelector('.quiz-summary-list');
    const finish = form.querySelector('.quiz-finish');
    let current = 0;

    const normalise = value => value.toLowerCase().trim().replace(/[.,!?;:]+/g, ' ').replace(/\s+/g, ' ');
    const updateProgress = () => { progress.style.width = Math.round((current / questions.length) * 100) + '%'; };
    const addHiddenAnswer = (question, value) => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'respostas[' + question.querySelector('input').name.match(/\d+/)[0] + ']';
        input.value = value;
        form.appendChild(input);
    };

    questions.forEach((question, index) => {
        question.querySelector('.quiz-confirm').addEventListener('click', () => {
            const selected = question.querySelector('input[type="radio"]:checked');
            if (!selected) {
                question.classList.add('quiz-needs-answer');
                return;
            }
            const correct = normalise(question.dataset.correct || '');
            const answer = normalise(selected.value);
            const isCorrect = answer === correct;
            selected.closest('.quiz-option').classList.add(isCorrect ? 'is-correct' : 'is-wrong');
            question.querySelectorAll('input[type="radio"]').forEach(input => { input.disabled = true; });
            addHiddenAnswer(question, selected.value);
            const feedback = question.querySelector('.quiz-feedback');
            feedback.className = 'quiz-feedback ' + (isCorrect ? 'is-correct' : 'is-wrong');
            feedback.textContent = isCorrect ? 'Correto! Muito bem.' : 'Ainda não. A resposta correta era: ' + question.dataset.correct;
            const summaryItem = document.createElement('div');
            summaryItem.className = 'quiz-summary-item ' + (isCorrect ? 'is-correct' : 'is-wrong');
            summaryItem.textContent = (index + 1) + '. ' + (isCorrect ? 'Correta' : 'Errada');
            summaryList.appendChild(summaryItem);
            question.querySelector('.quiz-confirm').disabled = true;
            current = index + 1;
            updateProgress();
            if (current < questions.length) {
                questions[index].classList.remove('is-active');
                questions[current].classList.add('is-active');
            } else {
                summary.classList.add('is-visible');
                finish.disabled = false;
                question.querySelector('.quiz-confirm').textContent = 'Resposta confirmada';
            }
        });
    });
    updateProgress();
})();
JS
);
?>
