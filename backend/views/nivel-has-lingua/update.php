<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\NivelHasLingua $model */

$this->title = 'Update Nivel Has Lingua: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Nivel Has Linguas', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="nivel-has-lingua-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
