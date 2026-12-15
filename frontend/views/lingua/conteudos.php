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
        <p class="text-muted mb-0">Aqui encontras os conteúdos disponíveis para esta língua.</p>
    </div>

    <?php if ($lingua->temas === []): ?>
        <div class="alert alert-info">Ainda não existem conteúdos disponíveis para esta língua.</div>
    <?php else: ?>
        <div class="accordion" id="temas-lingua">
            <?php foreach ($lingua->temas as $indice => $tema): ?>
                <?php $headingId = 'tema-heading-' . $tema->id; $collapseId = 'tema-collapse-' . $tema->id; ?>
                <div class="accordion-item mb-3 border rounded overflow-hidden">
                    <h2 class="accordion-header" id="<?= Html::encode($headingId) ?>">
                        <button class="accordion-button <?= $indice === 0 ? '' : 'collapsed' ?>" type="button" data-bs-toggle="collapse" data-bs-target="#<?= Html::encode($collapseId) ?>" aria-expanded="<?= $indice === 0 ? 'true' : 'false' ?>" aria-controls="<?= Html::encode($collapseId) ?>">
                            <?= Html::encode($tema->nome) ?>
                        </button>
                    </h2>
                    <div id="<?= Html::encode($collapseId) ?>" class="accordion-collapse collapse <?= $indice === 0 ? 'show' : '' ?>" aria-labelledby="<?= Html::encode($headingId) ?>" data-bs-parent="#temas-lingua">
                        <div class="accordion-body">
                            <?php if ($tema->perguntas === []): ?>
                                <p class="text-muted mb-0">Ainda não existem perguntas neste tema.</p>
                            <?php else: ?>
                                <div class="vstack gap-3">
                                    <?php foreach ($tema->perguntas as $pergunta): ?>
                                        <article class="border rounded p-3">
                                            <h3 class="h6"> <?= Html::encode($pergunta->enunciado) ?></h3>
                                            <?php if ($pergunta->respostas === []): ?>
                                                <p class="text-muted small mb-0">Sem respostas disponíveis.</p>
                                            <?php else: ?>
                                                <ul class="mb-0">
                                                    <?php foreach ($pergunta->respostas as $resposta): ?>
                                                        <li><?= Html::encode($resposta->resposta) ?></li>
                                                    <?php endforeach; ?>
                                                </ul>
                                            <?php endif; ?>
                                        </article>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="d-flex flex-wrap gap-2 mt-4">
        <?= Html::a('Voltar à minha área', ['minhas'], ['class' => 'btn ps-btn-primary']) ?>
        <?= Html::a('Ver todas as línguas', ['index'], ['class' => 'btn btn-outline-secondary']) ?>
    </div>
</div>
