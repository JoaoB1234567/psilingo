<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var common\models\NivelHasLingua $model */

$this->title = 'Create Nivel Has Lingua';
$this->params['breadcrumbs'][] = ['label' => 'Nivel Has Linguas', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="nivel-has-lingua-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
