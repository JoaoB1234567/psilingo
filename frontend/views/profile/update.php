<?php
use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;
 
/** @var yii\web\View $this */
 
$this->title = 'Editar perfil';
?>
<div class="profile-update ps-auth-page ps-profile">
    <div class="ps-auth-card--stacked ps-profile-card">
 
        <div class="ps-auth-top">
            <div class="ps-auth-heading">
                <h1><?= Html::encode($this->title) ?></h1>
                <p>Conta-nos um pouco sobre ti</p>
            </div>
        </div>
 
        <div class="ps-auth-body">
            <?php $form = ActiveForm::begin(); ?>
 
                <div class="row">
                    <div class="col-sm-6">
                        <?= $form->field($model, 'first_name')->textInput(['maxlength' => true])->label('Nome') ?>
                    </div>
                    <div class="col-sm-6">
                        <?= $form->field($model, 'last_name')->textInput(['maxlength' => true])->label('Apelido') ?>
                    </div>
                </div>
 
                <?= $form->field($model, 'phone')->textInput(['maxlength' => true, 'type' => 'tel'])->label('Telemóvel') ?>
                <?= $form->field($model, 'bio')->textarea(['rows' => 4])->label('Sobre mim') ?>
 
                <div class="d-flex gap-2 mt-4">
                    <?= Html::submitButton('Guardar', ['class' => 'btn ps-auth-submit flex-grow-1']) ?>
                    <?= Html::a('Cancelar', ['index'], ['class' => 'btn ps-profile-cancel']) ?>
                </div>
 
            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>
 