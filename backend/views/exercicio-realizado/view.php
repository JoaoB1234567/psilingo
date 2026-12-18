<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\ExercicioRealizado $model */

$this->title = 'Exercícios realizados';
\yii\web\YiiAsset::register($this);
?>
<div class="exercicio-realizado-view">

    <h2 class="record-heading"><?= Html::encode('Exercício realizado: #' . $model->id) ?></h2>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            ['label' => 'Resposta', 'value' => $model->resposta?->resposta ?? '—'],
            [
                'label' => 'Utilizador',
                'value' => static function ($model) {
                    $profile = $model->utilizador;
                    return $profile?->user?->username ?? $profile?->nome ?? '—';
                },
            ],
            ['label' => 'Pergunta', 'value' => $model->pergunta ? sprintf('Pergunta #%d — %s', $model->pergunta->id, $model->pergunta->tema?->nome ?? 'Sem tema') : '—'],
            'data_realizacao',
            'creation_datetime',
            'update_datetime',
        ],
    ]) ?>

</div>
