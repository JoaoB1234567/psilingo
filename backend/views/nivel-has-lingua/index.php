<?php

use common\models\NivelHasLingua;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Nivel Has Linguas';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="nivel-has-lingua-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Create Nivel Has Lingua', ['create'], ['class' => 'btn btn-success']) ?>
    </p>


    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'nivel_id',
            'lingua_id',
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
