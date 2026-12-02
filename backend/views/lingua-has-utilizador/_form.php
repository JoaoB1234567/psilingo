<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\LinguaHasUtilizador $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="lingua-has-utilizador-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'lingua_id')->textInput() ?>

    <?= $form->field($model, 'utilizador_id')->textInput() ?>

    <?= $form->field($model, 'data_inscricao')->textInput() ?>

    <?= $form->field($model, 'creation_datetime')->textInput() ?>

    <?= $form->field($model, 'update_datetime')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
