<?php

declare(strict_types=1);

/** @var yii\web\View $this */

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

    <!-- HERO -->
    <section class="ps-hero text-center">
        <div class="container py-5">
            <span class="ps-badge ps-badge-accent mb-4">CEFR A1–C2</span>
            <h1 class="ps-hero-title">Bem-vindo ao <span class="ps-gradient-text">Psilingo</span>!</h1>
            <p class="ps-lead mx-auto">A plataforma interativa de aprendizagem de línguas feita a pensar no teu futuro académico e profissional.</p>
            <div class="d-flex flex-column flex-sm-row justify-content-center gap-3 mt-4">
                <a class="btn ps-btn-primary btn-lg" href="<?= Url::to(['site/signup']) ?>">Começar agora</a>
                <a class="btn ps-btn-outline btn-lg" href="<?= Url::to(['site/about']) ?>">Saber Mais</a>
            </div>
        </div>
    </section>

    <div class="body-content">

        <!-- IDIOMAS -->
        <section id="idiomas" class="container pb-5">
            <h2 class="ps-section-title text-center">Idiomas Disponíveis</h2>
            <p class="ps-section-sub text-center mx-auto">Escolhe a língua que queres aprender e avança ao teu ritmo.</p>

            <div class="row g-4">
                <?php foreach ($languages as $lang): ?>
                    <div class="col-12 col-md-6 col-lg-4 d-flex">
                        <div class="ps-card ps-lang w-100 d-flex flex-column text-center">
                            <div class="ps-icon ps-flag mx-auto" aria-hidden="true">
                                <?= $lang['flag'] ?>
                            </div>
                            <h3 class="h4 mt-3"><?= Html::encode($lang['name']) ?></h3>
                            <span class="ps-badge mx-auto mb-3"><?= Html::encode($lang['level']) ?></span>
                            <p class="ps-text"><?= Html::encode($lang['description']) ?></p>
                            <a class="btn ps-btn-outline mt-auto" href="<?= Html::encode($lang['url']) ?>">
                                <?= Html::encode($lang['cta']) ?> »
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>

    </div>
</div>