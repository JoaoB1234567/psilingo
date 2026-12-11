<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Pergunta $model */

$this->title = 'Perguntas';
\yii\web\YiiAsset::register($this);
?>
<div class="pergunta-view">

    <h2 class="record-heading"><?= Html::encode('Pergunta #' . $model->id) ?></h2>

    <p>
        <?= Html::a('Editar', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Eliminar', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => ['confirm' => 'Tem a certeza de que pretende eliminar esta pergunta?', 'method' => 'post'],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            ['label' => 'Tema', 'value' => $model->tema?->nome ?? '—'],
            ['label' => 'Pergunta', 'attribute' => 'enunciado'],
            'creation_datetime',
            'update_datetime',
        ],
    ]) ?>

    <h3>Respostas</h3>
    <?php if ($model->respostas): ?>
        <ol>
            <?php foreach ($model->respostas as $resposta): ?>
                <li><?= Html::encode($resposta->resposta) ?></li>
            <?php endforeach; ?>
        </ol>
    <?php else: ?>
        <p class="text-muted">Esta pergunta ainda não tem respostas.</p>
    <?php endif; ?>
</div>
