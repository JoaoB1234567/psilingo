<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var common\models\Resposta $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="resposta-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'pergunta_id')->textInput() ?>

    <?= $form->field($model, 'resposta')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'creation_datetime')->textInput() ?>

    <?= $form->field($model, 'update_datetime')->textInput() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
