<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Lingua $model */

$this->title = 'Línguas';
\yii\web\YiiAsset::register($this);
?>
<div class="lingua-view">

    <h2 class="record-heading"><?= Html::encode($model->nome) ?></h2>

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
            [
                'label' => 'Criado por',
                'value' => static function ($model) {
                    $profile = $model->criadoPor;
                    return $profile?->user?->username ?? $profile?->nome ?? '—';
                },
            ],
            'nome',
            'detalhes',
            'creation_datetime',
            'update_datetime',
        ],
    ]) ?>

</div>
