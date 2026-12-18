<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\User $model */

$this->title = 'Utilizadores';
?>
<div class="user-update">

    <h2 class="record-heading"><?= Html::encode('Editar utilizador: ' . $model->username) ?></h2>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
