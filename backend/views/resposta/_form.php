<?php

use common\models\Pergunta;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var common\models\Resposta $model */
?>
<div class="resposta-form">
    <?php $form = ActiveForm::begin(); ?>
    <?= $form->field($model, 'pergunta_id')->dropDownList(
        ArrayHelper::map(Pergunta::find()->with('tema')->orderBy(['id' => SORT_ASC])->all(), 'id', static fn ($pergunta) => sprintf('Pergunta #%d — %s', $pergunta->id, $pergunta->tema->nome ?? 'Sem tema')),
        ['prompt' => 'Selecione a pergunta']
    ) ?>
    <?= $form->field($model, 'resposta')->textInput(['maxlength' => true, 'placeholder' => 'Escreva a resposta']) ?>
    <div class="form-group">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>
    <?php ActiveForm::end(); ?>
</div>
