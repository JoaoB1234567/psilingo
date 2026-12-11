<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Tema $model */

$this->title = 'Temas';
?>
<div class="tema-update">

    <h2 class="record-heading"><?= Html::encode('Editar tema: ' . $model->nome) ?></h2>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
