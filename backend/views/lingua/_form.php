<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var common\models\Lingua $model */
?>
<div class="lingua-form">
    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'nome')->textInput(['maxlength' => true]) ?>
    <?= $form->field($model, 'detalhes')->textarea(['rows' => 4, 'maxlength' => true]) ?>

    <div class="form-group">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>
    <?php ActiveForm::end(); ?>
</div>
