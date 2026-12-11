<?php

use hail812\adminlte\widgets\Menu;
use yii\helpers\Html;
?>
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="<?= \yii\helpers\Url::home() ?>" class="brand-link">
        <span class="brand-text font-weight-light">PSILingo Back-Office</span>
    </a>
    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="info">
                <a href="#" class="d-block">
                    <?= !Yii::$app->user->isGuest ? Html::encode(Yii::$app->user->identity->username) : 'Visitante' ?>
                </a>
            </div>
        </div>
        <nav class="mt-2">
            <?= Menu::widget([
                'items' => [
                    ['label' => 'Dashboard', 'icon' => 'tachometer-alt', 'url' => ['/site/index']],
                    [
                        'label' => 'Utilizadores', 'icon' => 'users', 'url' => ['/user/index'],
                        'visible' => Yii::$app->user->can('viewUsers'),
                    ],
                    [
                        'label' => 'Línguas', 'icon' => 'language', 'url' => ['/lingua/index'],
                        'visible' => Yii::$app->user->can('accessBackend'),
                    ],
                    [
                        'label' => 'Temas', 'icon' => 'book-open', 'url' => ['/tema/index'],
                        'visible' => Yii::$app->user->can('viewThemes'),
                    ],
                    [
                        'label' => 'Perguntas', 'icon' => 'question-circle', 'url' => ['/pergunta/index'],
                        'visible' => Yii::$app->user->can('viewExercises'),
                    ],
                    [
                        'label' => 'Respostas', 'icon' => 'check-circle', 'url' => ['/resposta/index'],
                        'visible' => Yii::$app->user->can('accessBackend'),
                    ],
                    [
                        'label' => 'Exercícios realizados', 'icon' => 'clipboard-check', 'url' => ['/exercicio-realizado/index'],
                        'visible' => Yii::$app->user->can('reviewContent'),
                    ],
                    [
                        'label' => 'Nível–Língua', 'icon' => 'link', 'url' => ['/nivel-has-lingua/index'],
                        'visible' => Yii::$app->user->can('viewThemes'),
                    ],
                    [
                        'label' => 'Inscrições', 'icon' => 'user-plus', 'url' => ['/lingua-has-utilizador/index'],
                        'visible' => Yii::$app->user->can('sysAdmin'),
                    ],
                ],
            ]); ?>
        </nav>
    </div>
</aside>
