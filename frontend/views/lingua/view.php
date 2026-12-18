<?php

/** @var yii\web\View $this */
/** @var common\models\Lingua $lingua */
/** @var bool $inscrita */

use yii\helpers\Html;

$this->title = $lingua->nome;
$niveis = array_values(array_filter(array_map(
    static fn ($associacao) => $associacao->nivel?->nivel,
    $lingua->nivelHasLinguas,
)));
$temas = array_values(array_filter(array_map(
    static fn ($tema) => $tema->nome,
    $lingua->temas,
)));
?>
<div class="lingua-view psilingo-home ps-language-page">
    <div class="mb-4">
        <p class="text-uppercase text-muted small fw-semibold mb-2">Língua</p>
        <h1 class="mb-2"><?= Html::encode($lingua->nome) ?></h1>
        <?php if ($niveis !== []): ?>
            <p class="text-muted mb-0">Níveis: <?= Html::encode(implode(' · ', $niveis)) ?></p>
        <?php endif; ?>
    </div>

    <div class="ps-card mb-3">
        <h2 class="h4">Sobre esta língua</h2>
        <p class="mb-0"><?= nl2br(Html::encode($lingua->detalhes)) ?></p>
    </div>

    <div class="d-flex flex-wrap gap-2 mb-4">
        <?php if ($inscrita): ?>
            <?= Html::a('Aceder aos conteúdos', ['conteudos', 'id' => $lingua->id], ['class' => 'btn ps-btn-primary']) ?>
        <?php else: ?>
            <?= Html::a('Inscrever', ['inscrever', 'id' => $lingua->id], ['class' => 'btn ps-btn-primary']) ?>
        <?php endif; ?>
        <?= Html::a('Ver línguas', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-md-7">
            <div class="ps-card h-100">
                <p class="text-muted small mb-2">Temas disponíveis</p>
                <?php if ($temas === []): ?>
                    <p class="mb-0 text-muted">Ainda não existem temas disponíveis.</p>
                <?php else: ?>
                    <ul class="mb-0 ps-3">
                        <?php foreach ($temas as $tema): ?>
                            <li><?= Html::encode($tema) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-md-5">
            <div class="ps-card h-100">
                <p class="text-muted small mb-1">Acesso</p>
                <p class="mb-0"><?= $inscrita ? 'Já tens acesso aos conteúdos.' : 'Inscreve-te para começar a aprender.' ?></p>
            </div>
        </div>
    </div>
</div>
