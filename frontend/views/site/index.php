<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var common\models\Lingua[] $linguas */

use yii\helpers\Html;

use yii\helpers\Html;
use yii\helpers\Url;

$this->title = 'Psilingo';

$languages = [
    [
        'name' => 'Inglês',
        'level' => 'Níveis A1 - C2',
        'description' => 'Explora conteúdos dinâmicos de inglês estruturados por níveis CEFR para acelerar a tua fluência profissional e diária.',
        'cta' => 'Explorar Inglês',
        'url' => '#',
        'flag' => <<<SVG
<svg viewBox="0 0 60 30" preserveAspectRatio="xMidYMid slice">
    <rect width="60" height="30" fill="#012169"/>
    <path d="M0 0L60 30M60 0L0 30" stroke="#fff" stroke-width="6"/>
    <path d="M0 0L60 30M60 0L0 30" stroke="#C8102E" stroke-width="2"/>
    <path d="M30 0v30M0 15h60" stroke="#fff" stroke-width="10"/>
    <path d="M30 0v30M0 15h60" stroke="#C8102E" stroke-width="6"/>
</svg>
SVG,
    ],
    [
        'name' => 'Francês',
        'level' => 'Níveis A1 - C2',
        'description' => 'Desenvolve competências de leitura, vocabulário e gramática em francês com exercícios práticos e intuitivos.',
        'cta' => 'Explorar Francês',
        'url' => '#',
        'flag' => <<<SVG
<svg viewBox="0 0 3 2" preserveAspectRatio="xMidYMid slice">
    <rect width="1" height="2" fill="#0055A4"/>
    <rect x="1" width="1" height="2" fill="#fff"/>
    <rect x="2" width="1" height="2" fill="#EF4135"/>
</svg>
SVG,
    ],
    [
        'name' => 'Espanhol',
        'level' => 'Níveis A1 - C2',
        'description' => 'Aprende espanhol de forma autónoma e interativa, focando em cenários reais do dia a dia e académico.',
        'cta' => 'Explorar Espanhol',
        'url' => '#',
        'flag' => <<<SVG
<svg viewBox="0 0 3 2" preserveAspectRatio="xMidYMid slice">
    <rect width="3" height="2" fill="#AA151B"/>
    <rect y="0.5" width="3" height="1" fill="#F1BF00"/>
</svg>
SVG,
    ],
];
?>
<div class="site-index psilingo-home ps-home-sky">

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
