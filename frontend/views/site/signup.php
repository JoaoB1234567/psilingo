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
$htmlIcon = <<<HTML
{label}<div class="input-group"><span class="input-group-text" aria-hidden="true">%s</span>{input}</div>{error}{hint}
HTML;
$labelOptions = ['class' => 'form-label fw-semibold small'];
?>
<div class="site-signup ps-auth-page d-flex align-items-center justify-content-center py-5">
    <div class="ps-auth-card ps-auth-card-signup">
        <div class="row g-0">
            <div class="col-lg-5 d-none d-lg-flex ps-auth-aside ps-auth-aside-signup">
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
                        <span class="ps-auth-kicker">O primeiro passo</span>
                        <h2>Aprende línguas.<br><span>Abre caminhos.</span></h2>
                        <p>Cria o teu espaço e evolui com conteúdos pensados para o teu futuro académico e profissional.</p>
                    </div>
                    <div class="ps-auth-progress" aria-label="Começa a tua jornada"><span></span><span></span><span></span></div>
                </div>
            </div>

            <div class="col-lg-7">
                <div class="ps-auth-form-panel">
                    <div class="d-lg-none ps-auth-mobile-brand">
                        <?= Html::img('@web/images/logo.png', ['alt' => 'Psilingo']) ?>
                        <span>Psilingo</span>
                    </div>
                    <div class="ps-auth-heading">
                        <span class="ps-auth-kicker">Começa hoje</span>
                        <h1><?= Html::encode($this->title) ?></h1>
                        <p>Preenche os teus dados e dá o primeiro passo na tua jornada.</p>
                    </div>

                    <?php $form = ActiveForm::begin(['id' => 'form-signup']); ?>
                    <?= $form->field($model, 'username', [
                        'options' => ['class' => 'mb-3'],
                        'template' => sprintf($htmlIcon, '&#128100;'),
                        'inputOptions' => [
                            'autofocus' => true,
                            'class' => 'form-control',
                            'placeholder' => 'escolhe um nome de utilizador',
                        ],
                    ])->textInput()->label('Nome de utilizador', $labelOptions) ?>

                    <?= $form->field($model, 'email', [
                        'options' => ['class' => 'mb-3'],
                        'template' => sprintf($htmlIcon, '&#9993;'),
                        'inputOptions' => [
                            'class' => 'form-control',
                            'placeholder' => 'o teu email',
                        ],
                    ])->textInput()->label('Email', $labelOptions) ?>

                    <?= $form->field($model, 'password', [
                        'options' => ['class' => 'mb-4'],
                        'template' => sprintf($htmlIcon, '&#128274;'),
                        'inputOptions' => [
                            'class' => 'form-control',
                            'placeholder' => 'cria uma palavra-passe',
                        ],
                    ])->passwordInput()->label('Palavra-passe', $labelOptions) ?>

                    <div class="d-grid">
                        <?= Html::submitButton('Criar a minha conta', [
                            'class' => 'btn ps-auth-submit btn-lg',
                            'name' => 'signup-button',
                        ]) ?>
                    </div>
                    <?php ActiveForm::end(); ?>

                    <p class="ps-auth-switch">Já tens uma conta? <?= Html::a('Entra aqui', ['site/login']) ?></p>
                    <div class="ps-auth-note">Ao criar uma conta, receberás um email para confirmar o teu endereço.</div>
                </div>
            </div>
        </div>
    </div>
</div>
