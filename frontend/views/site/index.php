<?php

/** @var yii\web\View $this */
/** @var common\models\Lingua[] $linguas */

use yii\helpers\Html;

$this->title = 'Psilingo';
?>
<div class="site-index psilingo-home">

    <section class="ps-hero py-5">
        <div class="container py-3">
            <div class="col-lg-8">
                <h1 class="ps-hero-title">Aprender línguas sem complicar no <span class="ps-brand">Psilingo</span></h1>
                <p class="ps-lead mt-3">
                    Pratica vocabulário, gramática e compreensão de leitura por níveis (A1–C2), ao teu ritmo.
                </p>
                <div class="d-flex flex-wrap gap-2 mt-4">
                    <?= Html::a('Criar conta grátis', ['site/signup'], ['class' => 'btn ps-btn-primary btn-lg']) ?>
                    <?= Html::a('Como funciona', ['site/about'], ['class' => 'btn ps-btn-outline btn-lg']) ?>
                </div>
            </div>
        </div>
    </section>

    <section id="idiomas" class="container py-5">
        <div class="mb-4">
            <h2 class="ps-section-title mb-1">Por onde queres começar?</h2>
            <p class="ps-section-sub mb-0">Escolhe uma língua e avança por etapas.</p>
        </div>

        <?php if ($linguas === []): ?>
            <div class="alert alert-info">Ainda não existem línguas disponíveis.</div>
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
                        <div class="ps-card ps-lang h-100 d-flex flex-column">
                            <div class="d-flex justify-content-between align-items-start gap-3 mb-2">
                                <h3 class="h5 mb-0"><?= Html::encode($lingua->nome) ?></h3>
                                <?php if ($niveis !== []): ?>
                                    <small class="text-muted text-end"><?= Html::encode(implode(' · ', $niveis)) ?></small>
                                <?php endif; ?>
                            </div>
                            <p class="ps-text flex-grow-1">
                                <?= Html::encode($lingua->detalhes) ?>
                            </p>
                            <div class="pt-2">
                                <?= Html::a('Ver língua', ['lingua/view', 'id' => $lingua->id], ['class' => 'btn ps-btn-outline btn-sm']) ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>

</div>
