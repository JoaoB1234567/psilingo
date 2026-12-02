<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\LinguaHasUtilizador $model */

$this->title = 'Update Lingua Has Utilizador: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Lingua Has Utilizadors', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="lingua-has-utilizador-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
