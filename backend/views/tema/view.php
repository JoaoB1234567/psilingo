<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Tema $model */

$this->title = 'Temas';
\yii\web\YiiAsset::register($this);
?>
<div class="tema-view">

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
            ['label' => 'Língua', 'value' => $model->lingua?->nome ?? '—'],
            ['label' => 'Nível', 'value' => $model->nivel?->nivel ?? '—'],
            'nome',
            'creation_datetime',
            'update_datetime',
        ],
    ]) ?>

</div>
