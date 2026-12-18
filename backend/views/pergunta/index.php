<?php

use common\models\Pergunta;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Perguntas';
?>
<div class="pergunta-index">

    <p>
        <?= Html::a('Criar pergunta', ['create'], ['class' => 'btn btn-success']) ?>
    </p>


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            ['attribute' => 'enunciado', 'label' => 'Pergunta'],
            [
                'attribute' => 'tema_id',
                'label' => 'Tema',
                'value' => static fn ($model) => $model->tema?->nome ?? '—',
            ],
            'creation_datetime',
            'update_datetime',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Pergunta $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
