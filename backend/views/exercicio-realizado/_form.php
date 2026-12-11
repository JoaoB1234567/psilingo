<?php

use common\models\Pergunta;
use common\models\Resposta;
use common\models\Utilizador;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var common\models\ExercicioRealizado $model */
?>
<div class="exercicio-realizado-form">
    <?php $form = ActiveForm::begin(); ?>
    <?= $form->field($model, 'pergunta_id')->dropDownList(
        ArrayHelper::map(Pergunta::find()->with('tema')->orderBy(['id' => SORT_ASC])->all(), 'id', static fn ($pergunta) => sprintf('Pergunta #%d — %s', $pergunta->id, $pergunta->tema->nome ?? 'Sem tema')),
        ['prompt' => 'Selecione a pergunta']
    ) ?>
    <?= $form->field($model, 'resposta_id')->dropDownList(
        ArrayHelper::map(Resposta::find()->with('pergunta')->orderBy(['id' => SORT_ASC])->all(), 'id', static fn ($resposta) => sprintf('Resposta #%d — %s', $resposta->id, $resposta->resposta)),
        ['prompt' => 'Selecione a resposta']
    ) ?>
    <?= $form->field($model, 'utilizador_id')->dropDownList(
        ArrayHelper::map(Utilizador::find()->orderBy(['nome' => SORT_ASC])->all(), 'id', 'nome'),
        ['prompt' => 'Selecione o utilizador']
    ) ?>
    <?= $form->field($model, 'data_realizacao')->input('datetime-local', [
        'value' => $model->data_realizacao ? date('Y-m-d\\TH:i', strtotime($model->data_realizacao)) : '',
    ]) ?>
    <div class="form-group">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>
    <?php ActiveForm::end(); ?>
</div>
