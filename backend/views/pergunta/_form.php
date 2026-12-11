<?php

use common\models\Tema;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var common\models\Pergunta $model */
/** @var array $answerTexts */
$answerTexts = $answerTexts ?: [''];
?>
<div class="pergunta-form">
    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'tema_id')->dropDownList(
        ArrayHelper::map(
            Tema::find()->with(['lingua', 'nivel'])->orderBy(['nome' => SORT_ASC])->all(),
            'id',
            static fn ($tema) => trim(($tema->lingua?->nome ?? '') . ' / ' . ($tema->nivel?->nome ?? '') . ' / ' . $tema->nome, ' /')
        ),
        ['prompt' => 'Selecione o tema']
    ) ?>

    <?= $form->field($model, 'enunciado')->textarea(['maxlength' => true, 'rows' => 3]) ?>

    <div class="form-group">
        <label>Respostas</label>
        <div id="respostas-container">
            <?php foreach ($answerTexts as $i => $answerText): ?>
                <div class="input-group mb-2 resposta-row">
                    <input type="text" name="respostas[]" class="form-control"
                           maxlength="45" value="<?= Html::encode($answerText) ?>"
                           placeholder="Escreva uma resposta">
                    <div class="input-group-append">
                        <button type="button" class="btn btn-outline-danger remover-resposta">Remover</button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <button type="button" id="adicionar-resposta" class="btn btn-outline-primary btn-sm">
            Adicionar resposta
        </button>
        <small class="form-text text-muted">Cada resposta pode ter até 45 caracteres. É necessário adicionar pelo menos uma.</small>
    </div>

    <div class="form-group">
        <?= Html::submitButton('Guardar', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>

<?php
$js = <<<'JS'
(function () {
    const container = document.getElementById('respostas-container');
    document.getElementById('adicionar-resposta').addEventListener('click', function () {
        const row = document.createElement('div');
        row.className = 'input-group mb-2 resposta-row';
        row.innerHTML = '<input type="text" name="respostas[]" class="form-control" maxlength="45" placeholder="Escreva uma resposta">' +
            '<div class="input-group-append"><button type="button" class="btn btn-outline-danger remover-resposta">Remover</button></div>';
        container.appendChild(row);
        row.querySelector('input').focus();
    });
    container.addEventListener('click', function (event) {
        if (event.target.classList.contains('remover-resposta')) {
            const rows = container.querySelectorAll('.resposta-row');
            if (rows.length > 1) event.target.closest('.resposta-row').remove();
            else rows[0].querySelector('input').value = '';
        }
    });
})();
JS;
$this->registerJs($js);
?>
