<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\LinguaHasUtilizador $model */

$this->title = 'Inscrições';
?>
<div class="lingua-has-utilizador-update">

    <h2 class="record-heading"><?= Html::encode('Editar inscrição: ' . ($model->lingua?->nome ?? ('#' . $model->id))) ?></h2>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
