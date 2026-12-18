<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Nivel $model */

$this->title = 'Níveis';
?>
<div class="nivel-update">

    <h2 class="record-heading"><?= Html::encode('Editar nível: ' . $model->nivel) ?></h2>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
