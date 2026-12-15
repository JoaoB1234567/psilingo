<?php

/** @var yii\web\View $this */
/** @var common\models\Lingua $lingua */
/** @var bool $inscrita */

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = $lingua->nome;
$niveis = array_values(array_filter(array_map(
    static fn ($associacao) => $associacao->nivel?->nivel,
    $lingua->nivelHasLinguas,
)));
?>
<div class="lingua-view psilingo-home ps-language-page">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
            <p class="text-uppercase text-muted small fw-semibold mb-2">Língua</p>
            <h1 class="mb-2"><?= Html::encode($lingua->nome) ?></h1>
            <?php if ($niveis !== []): ?>
                <p class="text-muted mb-0">Níveis: <?= Html::encode(implode(' · ', $niveis)) ?></p>
            <?php endif; ?>
        </div>
        <div>
            <?php if ($inscrita): ?>
                <?= Html::a('Aceder aos conteúdos', ['conteudos', 'id' => $lingua->id], ['class' => 'btn ps-btn-primary']) ?>
            <?php else: ?>
                <?= Html::a('Inscrever-me', ['inscrever', 'id' => $lingua->id], [
                    'class' => 'btn ps-btn-primary',
                    'data-method' => 'post',
                    'data-confirm' => 'Queres inscrever-te nesta língua?',
                ]) ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="ps-card mb-4">
        <h2 class="h4">Sobre esta língua</h2>
        <p class="mb-0"><?= nl2br(Html::encode($lingua->detalhes)) ?></p>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="ps-card h-100">
                <p class="text-muted small mb-1">Temas disponíveis</p>
                <p class="display-6 mb-0"><?= count($lingua->temas) ?></p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="ps-card h-100">
                <p class="text-muted small mb-1">Acesso</p>
                <p class="mb-0"><?= $inscrita ? 'Já tens acesso aos conteúdos.' : 'Inscreve-te para começar a aprender.' ?></p>
            </div>
        </div>
    </div>

    <?= Html::a('Voltar às línguas', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
</div>
