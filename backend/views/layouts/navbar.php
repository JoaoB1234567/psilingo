<?php

use yii\helpers\Html;
use yii\helpers\Url;

?>
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
        <li class="nav-item">
            <?= Html::beginForm(Url::to(['/site/logout']), 'post', ['class' => 'm-0']) ?>
                <?= Yii::$app->request->csrfInput() ?>
                <?= Html::submitButton('<i class="fas fa-sign-out-alt"></i> Sair', [
                    'class' => 'nav-link border-0 bg-transparent',
                    'title' => 'Terminar Sessão',
                ]) ?>
            <?= Html::endForm() ?>
        </li>
    </ul>
</nav>
