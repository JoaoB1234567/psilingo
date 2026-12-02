<?php

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'Psilingo';

$idiomas = [
    [
        'nome' => 'Inglês',
        'niveis' => 'A1–C2',
        'descricao' => 'Vocabulário, gramática e leitura para desenrascar no dia a dia, nos estudos ou no trabalho.',
        'url' => ['site/index', '#' => 'idiomas'],
        'bandeira' => '<svg width="24" height="16" viewBox="0 0 60 30" aria-hidden="true">'
            . '<rect width="60" height="30" fill="#012169"/>'
            . '<path d="M0 0L60 30M60 0L0 30" stroke="#fff" stroke-width="6"/>'
            . '<path d="M0 0L60 30M60 0L0 30" stroke="#C8102E" stroke-width="2"/>'
            . '<path d="M30 0v30M0 15h60" stroke="#fff" stroke-width="10"/>'
            . '<path d="M30 0v30M0 15h60" stroke="#C8102E" stroke-width="6"/>'
            . '</svg>',
    ],
    [
        'nome' => 'Francês',
        'niveis' => 'A1–C2',
        'descricao' => 'Exercícios simples e progressivos para ganhares confiança a ler e a perceber o essencial.',
        'url' => ['site/index', '#' => 'idiomas'],
        'bandeira' => '<svg width="24" height="16" viewBox="0 0 3 2" aria-hidden="true">'
            . '<rect width="1" height="2" fill="#0055A4"/>'
            . '<rect x="1" width="1" height="2" fill="#fff"/>'
            . '<rect x="2" width="1" height="2" fill="#EF4135"/>'
            . '</svg>',
    ],
    [
        'nome' => 'Espanhol',
        'niveis' => 'A1–C2',
        'descricao' => 'Prática prática e direta, com situações reais para avançares ao teu ritmo sem complicações.',
        'url' => ['site/index', '#' => 'idiomas'],
        'bandeira' => '<svg width="24" height="16" viewBox="0 0 3 2" aria-hidden="true">'
            . '<rect width="3" height="2" fill="#AA151B"/>'
            . '<rect y="0.5" width="3" height="1" fill="#F1BF00"/>'
            . '</svg>',
    ],
];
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
            <p class="ps-section-sub mb-0">Escolhe um idioma e avança por etapas.</p>
        </div>

        <div class="row g-4">
            <?php foreach ($idiomas as $idioma): ?>
                <div class="col-12 col-md-4">
                    <div class="ps-card ps-lang h-100 d-flex flex-column">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="ps-flag-sm d-inline-flex align-items-center"><?= $idioma['bandeira'] ?></span>
                                <h3 class="h5 mb-0"><?= Html::encode($idioma['nome']) ?></h3>
                            </div>
                            <small class="text-muted"><?= Html::encode($idioma['niveis']) ?></small>
                        </div>
                        <p class="ps-text flex-grow-1">
                            <?= Html::encode($idioma['descricao']) ?>
                        </p>
                        <div class="pt-2">
                            <?= Html::a('Ver conteúdos', $idioma['url'], ['class' => 'btn ps-btn-outline btn-sm']) ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

</div>