<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\NivelHasLingua $model */

$this->title = 'Nível–Língua';
\yii\web\YiiAsset::register($this);
?>
<div class="nivel-has-lingua-view">

    <h2 class="record-heading"><?= Html::encode(($model->nivel?->nivel ?? '') . ' — ' . ($model->lingua?->nome ?? ('#' . $model->id))) ?></h2>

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
            ['label' => 'Nível', 'value' => $model->nivel?->nivel ?? '—'],
            ['label' => 'Língua', 'value' => $model->lingua?->nome ?? '—'],
            'creation_datetime',
            'update_datetime',
        ],
    ]) ?>

</div>
