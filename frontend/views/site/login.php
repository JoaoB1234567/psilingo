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
$htmlIcon = <<<HTML
{label}<div class="input-group"><span class="input-group-text" aria-hidden="true">%s</span>{input}</div>{error}{hint}
HTML;
$labelOptions = ['class' => 'form-label fw-semibold small'];
?>
<div class="site-login ps-auth-page d-flex align-items-center justify-content-center py-5">
    <div class="ps-auth-card">
        <div class="row g-0">
            <div class="col-lg-5 d-none d-lg-flex ps-auth-aside ps-auth-aside-login">
                <div class="ps-auth-aside-content">
                    <a class="ps-auth-logo" href="<?= Yii::$app->homeUrl ?>" aria-label="Voltar ao início">
                        <?= Html::img('@web/images/logo.png', [
                            'alt' => 'Psilingo',
                            'width' => 42,
                            'height' => 42,
                            'style' => 'width:42px;height:42px;max-width:42px;max-height:42px;object-fit:contain;',
                        ]) ?>
                        <span>Psilingo</span>
                    </a>
                    <div class="ps-auth-illustration" aria-hidden="true">
                        <?= Html::img('@web/images/logo.png', [
                            'alt' => '',
                            'width' => 230,
                            'height' => 230,
                            'style' => 'width:230px;height:230px;max-width:100%;object-fit:contain;',
                        ]) ?>
                    </div>
                    <div>
                        <span class="ps-auth-kicker">A tua jornada continua</span>
                        <h2>Volta a aprender<br><span>sem complicações.</span></h2>
                        <p>Retoma as tuas lições e transforma cada nova palavra numa oportunidade.</p>
                    </div>
                    <div class="ps-auth-dots" aria-hidden="true"><i></i><i></i><i></i></div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="ps-auth-form-panel">
                    <div class="d-lg-none ps-auth-mobile-brand">
                        <?= Html::img('@web/images/logo.png', [
                            'alt' => 'Psilingo',
                            'width' => 42,
                            'height' => 42,
                            'style' => 'width:42px;height:42px;max-width:42px;max-height:42px;object-fit:contain;',
                        ]) ?>
                        <span>Psilingo</span>
                    </div>
                    <div class="ps-auth-heading">
                        <span class="ps-auth-kicker">Bem-vindo de volta</span>
                        <h1><?= Html::encode($this->title) ?></h1>
                        <p>Entra na tua conta e continua a aprender ao teu ritmo.</p>
                    </div>

                    <?php $form = ActiveForm::begin(['id' => 'login-form']); ?>
                    <?= $form->field($model, 'username', [
                        'options' => ['class' => 'mb-3'],
                        'template' => sprintf($htmlIcon, '&#128100;'),
                        'inputOptions' => [
                            'class' => 'form-control',
                            'placeholder' => 'o teu nome de utilizador',
                            'autofocus' => true,
                        ],
                    ])->textInput()->label('Nome de utilizador', $labelOptions) ?>

                    <?= $form->field($model, 'password', [
                        'options' => ['class' => 'mb-3'],
                        'template' => sprintf($htmlIcon, '&#128274;'),
                        'inputOptions' => [
                            'class' => 'form-control',
                            'placeholder' => 'a tua palavra-passe',
                        ],
                    ])->passwordInput()->label('Palavra-passe', $labelOptions) ?>

                    <div class="d-flex justify-content-between align-items-center mb-4 ps-auth-options">
                        <?= $form->field($model, 'rememberMe')->checkbox(['label' => 'Lembrar-me', 'class' => 'mb-0']) ?>
                        <?= Html::a('Esqueceste-te?', ['site/request-password-reset']) ?>
                    </div>

                    <div class="d-grid">
                        <?= Html::submitButton('Entrar na conta', [
                            'class' => 'btn ps-auth-submit btn-lg',
                            'name' => 'login-button',
                        ]) ?>
                    </div>
                    <?php ActiveForm::end(); ?>

                    <p class="ps-auth-switch">Ainda não tens conta? <?= Html::a('Cria uma agora', ['site/signup']) ?></p>
                    <div class="ps-auth-help"><?= Html::a('Não recebeste o email de confirmação?', ['site/resend-verification-email']) ?></div>
                </div>
            </div>
        </div>
    </div>
</div>
