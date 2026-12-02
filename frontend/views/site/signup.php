<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \frontend\models\SignupForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Criar conta no Psilingo';
$this->params['breadcrumbs'][] = $this->title;
$this->params['meta_description'] = 'Cria uma conta Psilingo e começa a aprender línguas de forma interativa.';
$this->params['meta_keywords'] = 'psilingo, registo, criar conta, aprender línguas';

$fieldTemplate = <<<HTML
{label}
<div class="input-group ps-auth-input-group">
    <span class="input-group-text" aria-hidden="true">%s</span>
    {input}
</div>
{error}{hint}
HTML;

$labelOptions = ['class' => 'form-label fw-medium small'];
?>
<div class="site-signup ps-auth-page d-flex align-items-center justify-content-center py-4 py-md-5">
    <div class="ps-auth-card ps-auth-card--stacked">
        <div class="ps-auth-top">
            <a class="ps-auth-brand" href="<?= Yii::$app->homeUrl ?>" aria-label="Voltar ao início">
                <?= Html::img('@web/images/logo.png', [
                    'alt' => 'Psilingo',
                    'width' => 40,
                    'height' => 40,
                ]) ?>
                <span>Psilingo</span>
            </a>

            <div class="ps-auth-heading">
                <h1><?= Html::encode($this->title) ?></h1>
                <p>Começa a aprender línguas ao teu ritmo.</p>
            </div>
        </div>

        <div class="ps-auth-body">
            <?php $form = ActiveForm::begin([
                'id' => 'form-signup',
                'fieldConfig' => [
                    'errorOptions' => ['class' => 'invalid-feedback d-block small mt-1'],
                ],
            ]); ?>

            <?= $form->field($model, 'username', [
                'options' => ['class' => 'mb-3'],
                'template' => sprintf($fieldTemplate, '👤'),
                'inputOptions' => [
                    'autofocus' => true,
                    'class' => 'form-control',
                    'placeholder' => 'Escolhe um nome de utilizador',
                    'autocomplete' => 'username',
                ],
            ])->textInput()->label('Nome de utilizador', $labelOptions) ?>

            <?= $form->field($model, 'email', [
                'options' => ['class' => 'mb-3'],
                'template' => sprintf($fieldTemplate, '✉'),
                'inputOptions' => [
                    'class' => 'form-control',
                    'placeholder' => 'O teu email',
                    'autocomplete' => 'email',
                ],
            ])->textInput()->label('Email', $labelOptions) ?>

            <?= $form->field($model, 'password', [
                'options' => ['class' => 'mb-4'],
                'template' => sprintf($fieldTemplate, '🔒'),
                'inputOptions' => [
                    'class' => 'form-control',
                    'placeholder' => 'Cria uma palavra-passe',
                    'autocomplete' => 'new-password',
                ],
            ])->passwordInput()->label('Palavra-passe', $labelOptions) ?>

            <div class="d-grid">
                <?= Html::submitButton('Criar conta', [
                    'class' => 'btn ps-auth-submit btn-lg',
                    'name' => 'signup-button',
                ]) ?>
            </div>

            <?php ActiveForm::end(); ?>

            <p class="ps-auth-switch">
                Já tens conta? <?= Html::a('Entra aqui', ['site/login']) ?>
            </p>
            <div class="ps-auth-note">
                Enviaremos um email para confirmar o teu endereço.
            </div>
        </div>
    </div>
</div>