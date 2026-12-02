<?php

declare(strict_types=1);

/** @var yii\web\View $this */
/** @var yii\bootstrap5\ActiveForm $form */
/** @var \frontend\models\ContactForm $model */

use yii\bootstrap5\ActiveForm;
use yii\bootstrap5\Html;
use yii\captcha\Captcha;

$this->title = 'Contact us';
$this->params['breadcrumbs'][] = $this->title;
$this->params['meta_description'] = 'Get in touch with us. Send us a message using the contact form.';
$this->params['meta_keywords'] = 'yii, yii2, contact, support, feedback';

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
<div class="site-contact ps-auth-page d-flex align-items-center justify-content-center py-4 py-md-5">
    <div class="ps-auth-card ps-auth-card--stacked ps-auth-card--contact">
        <div class="ps-auth-top">
            <a class="ps-auth-brand" href="<?= Yii::$app->homeUrl ?>" aria-label="Back to home">
                <?= Html::img('@web/images/logo.png', [
                    'alt' => 'Psilingo',
                    'width' => 40,
                    'height' => 40,
                ]) ?>
                <span>Psilingo</span>
            </a>

            <div class="ps-auth-heading">
                <h1><?= Html::encode($this->title) ?></h1>
                <p>Fill out the form below and we will get back to you.</p>
            </div>
        </div>

        <div class="ps-auth-body">
            <?php $form = ActiveForm::begin([
                'id' => 'contact-form',
                'fieldConfig' => [
                    'errorOptions' => ['class' => 'invalid-feedback d-block small mt-1'],
                ],
            ]); ?>

            <div class="row g-3 mb-3">
                <div class="col-sm-6">
                    <?= $form->field($model, 'name', [
                        'options' => ['class' => 'mb-0'],
                        'template' => sprintf($fieldTemplate, '👤'),
                        'inputOptions' => [
                            'class' => 'form-control',
                            'placeholder' => 'Your name',
                            'autofocus' => true,
                            'autocomplete' => 'name',
                        ],
                    ])->label('Your Name', $labelOptions) ?>
                </div>

                <div class="col-sm-6">
                    <?= $form->field($model, 'email', [
                        'options' => ['class' => 'mb-0'],
                        'template' => sprintf($fieldTemplate, '✉'),
                        'inputOptions' => [
                            'class' => 'form-control',
                            'placeholder' => 'email@example.com',
                            'autocomplete' => 'email',
                        ],
                    ])->label('Your Email', $labelOptions) ?>
                </div>
            </div>

            <?= $form->field($model, 'subject', [
                'options' => ['class' => 'mb-3'],
                'template' => sprintf($fieldTemplate, '💬'),
                'inputOptions' => [
                    'class' => 'form-control',
                    'placeholder' => 'Subject',
                ],
            ])->label('Subject', $labelOptions) ?>

            <?= $form->field($model, 'body', [
                'options' => ['class' => 'mb-3'],
                'template' => '{label}{input}{error}{hint}',
                'inputOptions' => [
                    'class' => 'form-control ps-contact-textarea',
                    'placeholder' => 'Your message...',
                ],
            ])->textarea()->label('Message', $labelOptions) ?>

            <div class="mb-4 ps-contact-captcha">
                <?= $form->field($model, 'verifyCode', [
                    'enableLabel' => false,
                    'options' => ['class' => 'mb-0'],
                    'inputOptions' => [
                        'class' => 'form-control ps-captcha-input',
                        'aria-label' => 'Verification code',
                        'placeholder' => 'Code',
                    ],
                ])->widget(Captcha::class, [
                    'template' => '<div class="d-flex align-items-center gap-2 flex-wrap">{image}{input}</div>',
                ]) ?>
            </div>

            <div class="d-grid">
                <?= Html::submitButton('Submit', [
                    'class' => 'btn ps-auth-submit btn-lg',
                    'name' => 'contact-button',
                ]) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>