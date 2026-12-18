<?php

use common\models\Tema;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Temas';
?>
<div class="tema-index">

    <p>
        <?= Html::a('Create Tema', ['create'], ['class' => 'btn btn-success']) ?>
    </p>


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            [
                'attribute' => 'lingua_id',
                'label' => 'Língua',
                'value' => static fn ($model) => $model->lingua?->nome ?? '—',
            ],
            [
                'attribute' => 'nivel_id',
                'label' => 'Nível',
                'value' => static fn ($model) => $model->nivel?->nivel ?? '—',
            ],
            'nome',
            'creation_datetime',
            //'update_datetime',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Tema $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
