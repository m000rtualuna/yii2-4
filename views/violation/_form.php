<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/** @var yii\web\View $this */
/** @var app\models\Violation $model */
/** @var yii\widgets\ActiveForm $form */
?>

<div class="violation-form">

    <?php $form = ActiveForm::begin(); ?>

    <?= $form->field($model, 'car_id')->dropDownList(
        \yii\helpers\ArrayHelper::map(\app\models\Car::find()->all(), 'id', 'brand'),
        ['prompt' => 'Выберите автомобиль']
    ) ?>

    <?= $form->field($model, 'type_id')->dropDownList(
        \yii\helpers\ArrayHelper::map(\app\models\ViolationType::find()->all(), 'id', 'type_name'),
        ['prompt' => 'Выберите вид нарушения']
    ) ?>

    <?= $form->field($model, 'is_payed')->checkbox() ?>

    <div class="form-group">
        <?= Html::submitButton('Save', ['class' => 'btn btn-success']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
