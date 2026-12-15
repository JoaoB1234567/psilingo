<?php

/** @var yii\web\View $this */
/** @var common\models\Lingua[] $linguas */
/** @var bool $mineOnly */

use yii\helpers\Html;

$this->title = $mineOnly ? 'As minhas línguas' : 'Línguas';
?>
<div class="lingua-index psilingo-home ps-language-page">
    <div class="mb-4">
        <p class="text-uppercase text-muted small fw-semibold mb-2">Psilingo</p>
        <h1><?= Html::encode($this->title) ?></h1>
        <p class="text-muted mb-0">
            <?= $mineOnly ? 'Continua a aprender nas línguas em que estás inscrito.' : 'Explora as línguas disponíveis e escolhe por onde começar.' ?>
        </p>
    </div>

    <?php if ($linguas === []): ?>
        <div class="alert alert-info">
            <?= $mineOnly ? 'Ainda não estás inscrito em nenhuma língua.' : 'Ainda não existem línguas disponíveis.' ?>
        </div>
        <?php if ($mineOnly): ?>
            <?= Html::a('Explorar línguas', ['index'], ['class' => 'btn ps-btn-primary']) ?>
        <?php endif; ?>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($linguas as $lingua): ?>
                <?php
                $niveis = array_values(array_filter(array_map(
                    static fn ($associacao) => $associacao->nivel?->nivel,
                    $lingua->nivelHasLinguas,
                )));
                ?>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="ps-card h-100 d-flex flex-column">
                        <h2 class="h5"><?= Html::encode($lingua->nome) ?></h2>
                        <p class="text-muted small"><?= Html::encode($niveis === [] ? 'Níveis a definir' : implode(' · ', $niveis)) ?></p>
                        <p class="flex-grow-1"><?= Html::encode($lingua->detalhes) ?></p>
                        <?= Html::a($mineOnly ? 'Abrir conteúdos' : 'Ver detalhes', [$mineOnly ? 'conteudos' : 'view', 'id' => $lingua->id], ['class' => 'btn ps-btn-primary']) ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
