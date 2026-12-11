<?php

use common\models\Resposta;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Respostas';
?>
<div class="resposta-index">

    <p>
        <?= Html::a('Create Resposta', ['create'], ['class' => 'btn btn-success']) ?>
    </p>


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            [
                'attribute' => 'pergunta_id',
                'label' => 'Pergunta',
                'value' => static fn ($model) => $model->pergunta
                    ? sprintf('Pergunta #%d — %s', $model->pergunta->id, $model->pergunta->tema?->nome ?? 'Sem tema')
                    : '—',
            ],
            'resposta',
            'creation_datetime',
            'update_datetime',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Resposta $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
