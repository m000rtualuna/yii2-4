<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\Violation $model */

$this->title = 'Добавление нарушения';
$this->params['breadcrumbs'][] = ['label' => 'Violations', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="violation-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
