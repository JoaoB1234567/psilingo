<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var common\models\Nivel $model */
?>
<div class="nivel-form">
    <?php $form = ActiveForm::begin(); ?>
    <?= $form->field($model, 'nivel')->textInput(['maxlength' => true, 'placeholder' => 'Ex.: A1, B2']) ?>
    <div class="form-group">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>
    <?php ActiveForm::end(); ?>
</div>
