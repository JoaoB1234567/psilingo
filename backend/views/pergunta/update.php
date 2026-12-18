<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\Pergunta $model */

$this->title = 'Perguntas';
?>
<div class="pergunta-update">

    <h2 class="record-heading"><?= Html::encode('Editar pergunta #' . $model->id) ?></h2>

    <?= $this->render('_form', [
        'model' => $model,
        'answerTexts' => $answerTexts,
    ]) ?>

</div>
