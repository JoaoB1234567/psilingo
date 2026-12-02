<?php

use common\models\LinguaHasUtilizador;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Lingua Has Utilizadors';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="lingua-has-utilizador-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Lingua Has Utilizador', ['create'], ['class' => 'btn btn-success']) ?>
    </p>


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'lingua_id',
            'utilizador_id',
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
