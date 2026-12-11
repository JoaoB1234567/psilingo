<?php

use common\models\Lingua;
use common\models\Utilizador;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var common\models\LinguaHasUtilizador $model */
?>
<div class="lingua-has-utilizador-form">
    <?php $form = ActiveForm::begin(); ?>
    <?= $form->field($model, 'lingua_id')->dropDownList(
        ArrayHelper::map(Lingua::find()->orderBy(['nome' => SORT_ASC])->all(), 'id', 'nome'),
        ['prompt' => 'Selecione a língua']
    ) ?>
    <?= $form->field($model, 'utilizador_id')->dropDownList(
        ArrayHelper::map(Utilizador::find()->orderBy(['nome' => SORT_ASC])->all(), 'id', 'nome'),
        ['prompt' => 'Selecione o utilizador']
    ) ?>
    <div class="form-group">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>
    <?php ActiveForm::end(); ?>
</div>
