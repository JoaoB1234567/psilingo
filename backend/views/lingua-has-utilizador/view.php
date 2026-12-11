<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\LinguaHasUtilizador $model */

$this->title = 'Inscrições';
\yii\web\YiiAsset::register($this);
?>
<div class="lingua-has-utilizador-view">

    <h2 class="record-heading"><?= Html::encode('Inscrição: ' . ($model->lingua?->nome ?? ('#' . $model->id))) ?></h2>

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
            ['label' => 'Língua', 'value' => $model->lingua?->nome ?? '—'],
            [
                'label' => 'Utilizador',
                'value' => static function ($model) {
                    $profile = $model->utilizador;
                    return $profile?->user?->username ?? $profile?->nome ?? '—';
                },
            ],
            'data_inscricao',
            'creation_datetime',
            'update_datetime',
        ],
    ]) ?>

</div>
