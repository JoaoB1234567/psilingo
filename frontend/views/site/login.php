<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \common\models\LoginForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;

$this->title = 'Entrar no Psilingo';
$this->params['breadcrumbs'][] = $this->title;
$this->params['meta_description'] = 'Entra na tua conta Psilingo e continua a aprender línguas ao teu ritmo.';
$this->params['meta_keywords'] = 'psilingo, entrar, login, aprender línguas';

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
<div class="site-login ps-auth-page d-flex align-items-center justify-content-center py-4 py-md-5">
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
                <p>Continua a aprender línguas ao teu ritmo.</p>
            </div>
        </div>

        <div class="ps-auth-body">
            <?php $form = ActiveForm::begin([
                'id' => 'login-form',
                'fieldConfig' => [
                    'errorOptions' => ['class' => 'invalid-feedback d-block small mt-1'],
                ],
            ]); ?>

            <?= $form->field($model, 'username', [
                'options' => ['class' => 'mb-3'],
                'template' => sprintf($fieldTemplate, '👤'),
                'inputOptions' => [
                    'class' => 'form-control',
                    'placeholder' => 'O teu nome de utilizador',
                    'autofocus' => true,
                    'autocomplete' => 'username',
                ],
            ])->textInput()->label('Nome de utilizador', $labelOptions) ?>

            <?= $form->field($model, 'password', [
                'options' => ['class' => 'mb-3'],
                'template' => sprintf($fieldTemplate, '🔒'),
                'inputOptions' => [
                    'class' => 'form-control',
                    'placeholder' => 'A tua palavra-passe',
                    'autocomplete' => 'current-password',
                ],
            ])->passwordInput()->label('Palavra-passe', $labelOptions) ?>

            <div class="d-flex justify-content-between align-items-center mb-4 ps-auth-options">
                <?= $form->field($model, 'rememberMe', [
                    'options' => ['class' => 'mb-0'],
                ])->checkbox([
                    'label' => 'Lembrar-me',
                    'class' => 'form-check-input',
                ]) ?>
                <?= Html::a('Esqueceste-te?', ['site/request-password-reset']) ?>
            </div>

            <div class="d-grid">
                <?= Html::submitButton('Entrar', [
                    'class' => 'btn ps-auth-submit btn-lg',
                    'name' => 'login-button',
                ]) ?>
            </div>

            <?php ActiveForm::end(); ?>

            <p class="ps-auth-switch">
                Ainda não tens conta? <?= Html::a('Criar conta', ['site/signup']) ?>
            </p>
            <div class="ps-auth-help">
                <?= Html::a('Reenviar email de confirmação', ['site/resend-verification-email']) ?>
            </div>
        </div>
    </div>
</div>