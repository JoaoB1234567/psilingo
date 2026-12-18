<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\ExercicioRealizado $model */

$this->title = 'Create Exercicio Realizado';
$this->params['breadcrumbs'][] = ['label' => 'Exercicio Realizados', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="exercicio-realizado-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
