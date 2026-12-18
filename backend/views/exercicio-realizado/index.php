<?php

use common\models\ExercicioRealizado;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Exercícios realizados';
?>
<div class="exercicio-realizado-index">

    <p>
        <?= Html::a('Create Exercicio Realizado', ['create'], ['class' => 'btn btn-success']) ?>
    </p>


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            [
                'attribute' => 'resposta_id',
                'label' => 'Resposta',
                'value' => static fn ($model) => $model->resposta?->resposta ?? '—',
            ],
            [
                'attribute' => 'utilizador_id',
                'label' => 'Utilizador',
                'value' => static function ($model) {
                    $profile = $model->utilizador;
                    return $profile?->user?->username ?? $profile?->nome ?? '—';
                },
            ],
            [
                'attribute' => 'pergunta_id',
                'label' => 'Pergunta',
                'value' => static fn ($model) => $model->pergunta
                    ? sprintf('Pergunta #%d — %s', $model->pergunta->id, $model->pergunta->tema?->nome ?? 'Sem tema')
                    : '—',
            ],
            'data_realizacao',
            //'creation_datetime',
            //'update_datetime',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, ExercicioRealizado $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
