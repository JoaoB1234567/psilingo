<?php

use common\models\ExercicioRealizado;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Exercicio Realizados';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="exercicio-realizado-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Exercicio Realizado', ['create'], ['class' => 'btn btn-success']) ?>
    </p>


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'resposta_id',
            'utilizador_id',
            'pergunta_id',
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
