<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\ExercicioRealizado $model */

$this->title = 'Exercícios realizados';
?>
<div class="exercicio-realizado-update">

    <h2 class="record-heading"><?= Html::encode('Editar exercício realizado: #' . $model->id) ?></h2>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
