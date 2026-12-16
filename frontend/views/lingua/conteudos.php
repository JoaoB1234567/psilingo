<?php

/** @var yii\web\View $this */
/** @var common\models\Lingua $lingua */

use yii\helpers\Html;

$this->title = 'Conteúdos de ' . $lingua->nome;
?>
<div class="lingua-conteudos psilingo-home ps-language-page">
    <div class="mb-4">
        <p class="text-uppercase text-muted small fw-semibold mb-2">Área de aprendizagem</p>
        <h1 class="mb-2"><?= Html::encode($lingua->nome) ?></h1>
        <p class="text-muted mb-0">Escolhe um tema para abrir o respetivo quiz. As perguntas só aparecem na página do quiz.</p>
    </div>

    <?php if ($lingua->temas === []): ?>
        <div class="alert alert-info">Ainda não existem conteúdos disponíveis para esta língua.</div>
    <?php else: ?>
        <div class="row g-4">
            <?php foreach ($lingua->temas as $tema): ?>
                <div class="col-md-6 col-lg-4">
                    <article class="ps-card h-100 d-flex flex-column">
                        <p class="text-uppercase text-muted small fw-semibold mb-2">Tema</p>
                        <h2 class="h5"><?= Html::encode($tema->nome) ?></h2>
                        <p class="text-muted small flex-grow-1 mb-3">Conteúdo do tema organizado para o teu percurso.</p>
                        <?= Html::a('Abrir quiz', ['conteudo-quiz', 'id' => $lingua->id, 'tema_id' => $tema->id], ['class' => 'btn ps-btn-primary align-self-start']) ?>
                    </article>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="d-flex flex-wrap gap-2 mt-4">
        <?= Html::a('Voltar à minha área', ['minhas'], ['class' => 'btn ps-btn-primary']) ?>
        <?= Html::a('Ver todas as línguas', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>
</div>
