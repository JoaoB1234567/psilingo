<?php

use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var common\models\Nivel $model */

$this->title = 'Níveis';
\yii\web\YiiAsset::register($this);
?>
<div class="nivel-view">

    <h2 class="record-heading"><?= Html::encode($model->nivel) ?></h2>


    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'id',
            'nivel',
            'creation_datetime',
            'update_datetime',
        ],
    ]) ?>

</div>
