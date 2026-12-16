<?php

/** @var yii\web\View $this */
/** @var common\models\Lingua $lingua */
/** @var array<int, string> $niveis */
/** @var int $nivelId */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Inscrever em ' . $lingua->nome;
?>
<div class="lingua-inscrever psilingo-home ps-language-page">
    <div class="mb-4">
        <p class="text-uppercase text-muted small fw-semibold mb-2">Nova inscrição</p>
        <h1 class="mb-2">Aprender <?= Html::encode($lingua->nome) ?></h1>
        <p class="text-muted mb-0">Escolhe o nível que melhor corresponde aos teus conhecimentos. Em seguida, farás um pequeno teste de validação.</p>
    </div>

    <div class="ps-card mb-4">
        <h2 class="h4">Em que nível estás?</h2>
        <p class="text-muted">A escolha do nível define o teste e o ponto de partida dos teus conteúdos.</p>
        <?= Html::beginForm(Url::to(['inscrever', 'id' => $lingua->id]), 'post') ?>
            <div class="mb-4">
                <label class="form-label" for="nivel-id">Nível</label>
                <?= Html::dropDownList('nivel_id', $nivelId ?: null, $niveis, [
                    'id' => 'nivel-id',
                    'class' => 'form-select',
                    'prompt' => 'Seleciona o teu nível',
                    'required' => true,
                ]) ?>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <?= Html::submitButton('Continuar para o teste', ['class' => 'btn ps-btn-primary']) ?>
                <?= Html::a('Voltar', ['view', 'id' => $lingua->id], ['class' => 'btn btn-outline-secondary']) ?>
            </div>
        <?= Html::endForm() ?>
    </div>
</div>
