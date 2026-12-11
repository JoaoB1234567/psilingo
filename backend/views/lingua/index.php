<?php

use common\models\Lingua;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Línguas';
?>
<div class="lingua-index">

    <p>
        <?= Html::a('Create Lingua', ['create'], ['class' => 'btn btn-success']) ?>
    </p>


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            [
                'attribute' => 'criado_por',
                'label' => 'Criado por',
                'value' => static function ($model) {
                    $profile = $model->criadoPor;
                    return $profile?->user?->username ?? $profile?->nome ?? '—';
                },
            ],
            'nome',
            'detalhes',
            'creation_datetime',
            //'update_datetime',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Lingua $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
