<?php

use common\models\NivelHasLingua;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Nível–Língua';
?>
<div class="nivel-has-lingua-index">

    <p>
        <?= Html::a('Create Nivel Has Lingua', ['create'], ['class' => 'btn btn-success']) ?>
    </p>


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            [
                'attribute' => 'nivel_id',
                'label' => 'Nível',
                'value' => static fn ($model) => $model->nivel?->nivel ?? '—',
            ],
            [
                'attribute' => 'lingua_id',
                'label' => 'Língua',
                'value' => static fn ($model) => $model->lingua?->nome ?? '—',
            ],
            'creation_datetime',
            'update_datetime',
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, NivelHasLingua $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                 }
            ],
        ],
    ]); ?>


</div>
