<?php
use yii\helpers\Html;
 
/** @var yii\web\View $this */
 
$this->title = 'Perfil';
 
$user = $model->user;
$fullName = trim($model->first_name . ' ' . $model->last_name);
$displayName = $fullName !== '' ? $fullName : $user->username;
$initial = mb_strtoupper(mb_substr($displayName, 0, 1));
 
// Пустое поле показываем мягким "Por preencher" вместо красного (not set)
$value = function ($text) {
    return trim((string) $text) !== ''
        ? Html::encode($text)
        : '<span class="ps-empty">Por preencher</span>';
};
?>
<div class="profile-index ps-auth-page ps-profile">
    <div class="ps-auth-card--stacked ps-profile-card">
 
        <div class="ps-auth-top ps-profile-head">
            <div class="ps-profile-avatar" aria-hidden="true"><?= Html::encode($initial) ?></div>
            <div class="ps-auth-heading">
                <h1><?= Html::encode($displayName) ?></h1>
                <p>@<?= Html::encode($user->username) ?></p>
            </div>
        </div>
 
        <div class="ps-auth-body">
            <dl class="ps-profile-list">
                <dt>Email</dt>
                <dd><?= Html::encode($user->email) ?></dd>
 
                <dt>Nome</dt>
                <dd><?= $value($model->first_name) ?></dd>
 
                <dt>Apelido</dt>
                <dd><?= $value($model->last_name) ?></dd>
 
                <dt>Telemóvel</dt>
                <dd><?= $value($model->phone) ?></dd>
 
                <dt>Sobre mim</dt>
                <dd><?= nl2br($value($model->bio)) ?></dd>
            </dl>
 
            <?= Html::a('Editar perfil', ['update'], ['class' => 'btn ps-auth-submit w-100']) ?>
 
            <?php if ($model->updated_at): ?>
                <p class="ps-auth-note mt-3 mb-0">
                    Atualizado em <?= Yii::$app->formatter->asDatetime($model->updated_at, 'dd/MM/yyyy, HH:mm') ?>
                </p>
            <?php endif; ?>
        </div>
    </div>
</div>
 