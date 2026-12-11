<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Resposta $model */

$this->title = 'Respostas';
?>
<div class="resposta-update">

    <h2 class="record-heading"><?= Html::encode('Editar resposta: ' . $model->resposta) ?></h2>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
