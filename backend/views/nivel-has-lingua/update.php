<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\NivelHasLingua $model */

$this->title = 'Nível–Língua';
?>
<div class="nivel-has-lingua-update">

    <h2 class="record-heading"><?= Html::encode('Editar associação nível–língua: ' . (($model->nivel?->nivel ?? '') . ' — ' . ($model->lingua?->nome ?? ('#' . $model->id)))) ?></h2>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
