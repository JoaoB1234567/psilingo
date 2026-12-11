<?php

use common\models\Lingua;
use common\models\Nivel;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var common\models\Tema $model */
?>
<div class="tema-form">
    <?php $form = ActiveForm::begin(); ?>
    <?= $form->field($model, 'lingua_id')->dropDownList(
        ArrayHelper::map(Lingua::find()->orderBy(['nome' => SORT_ASC])->all(), 'id', 'nome'),
        ['prompt' => 'Selecione a língua']
    ) ?>
    <?= $form->field($model, 'nivel_id')->dropDownList(
        ArrayHelper::map(Nivel::find()->orderBy(['nivel' => SORT_ASC])->all(), 'id', 'nivel'),
        ['prompt' => 'Selecione o nível']
    ) ?>
    <?= $form->field($model, 'nome')->textInput(['maxlength' => true]) ?>
    <div class="form-group">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>
    <?php ActiveForm::end(); ?>
</div>
