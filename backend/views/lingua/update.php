<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Lingua $model */

$this->title = 'Línguas';
?>
<div class="lingua-update">

    <h2 class="record-heading"><?= Html::encode('Editar língua: ' . $model->nome) ?></h2>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
