<?php

use common\models\LinguaHasUtilizador;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Inscrições';
?>
<div class="lingua-has-utilizador-index">

    <p>
        <?= Html::a('Create Lingua Has Utilizador', ['create'], ['class' => 'btn btn-success']) ?>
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
                'attribute' => 'utilizador_id',
                'label' => 'Utilizador',
                'value' => static function ($model) {
                    $profile = $model->utilizador;
                    return $profile?->user?->username ?? $profile?->nome ?? '—';
                },
            ],
            [
                'attribute' => 'nivel_id',
                'label' => 'Nível',
                'value' => static fn ($model) => $model->nivel?->nivel ?? '—',
            ],
            [
                'label' => 'Teste',
                'value' => static fn ($model) => $model->teste_score !== null && $model->teste_total !== null
                    ? $model->teste_score . ' / ' . $model->teste_total
                    : '—',
            ],
            'data_inscricao',
            'creation_datetime',
            //'update_datetime',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, LinguaHasUtilizador $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
