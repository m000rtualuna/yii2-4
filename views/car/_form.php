<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Car $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="car-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'number')->widget(\yii\widgets\MaskedInput::class, [
        'mask' => 'a999aa999',
        'clientOptions' => ['placeholder' => 'A999AA999']
    ]) ?>

    <?= $form->field($model, 'brand')->widget(\yii\widgets\MaskedInput::class, [
        'clientOptions' => [
            'regex' => '[A-z]{3,30}',
        ],
    ]) ?>

    <?= $form->field($model, 'owner_name')->widget(\yii\widgets\MaskedInput::class, [
        'clientOptions' => [
            'regex' => '[А-я-]{3,30}',
        ],
    ]) ?>

    <?= $form->field($model, 'owner_surname')->widget(\yii\widgets\MaskedInput::class, [
        'clientOptions' => [
            'regex' => '[А-я-]{3,30}',
        ],
    ]) ?>

    <?= $form->field($model, 'owner_patronymic')->widget(\yii\widgets\MaskedInput::class, [
        'clientOptions' => [
            'regex' => '[А-я]{3,30}',
        ],
    ]) ?>

    <div class="form-group">
        <?= Html::submitButton('Сохранить', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
