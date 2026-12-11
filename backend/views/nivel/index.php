<?php

use common\models\Nivel;
use yii\helpers\Html;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Níveis';
?>
<div class="nivel-index">

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

            'id',
            'nivel',
            'creation_datetime',
            'update_datetime',

        ],
    ]); ?>


</div>
