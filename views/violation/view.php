<?php

use app\models\Car;
use app\models\ViolationType;
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\Violation $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Нарушения', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="violation-view">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Изменить', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Удалить', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p>

    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            [
                'label' => 'Автомобиль',
                'value' => fn($model) => Car::findOne($model->car_id)->brand ?? null,
            ],
            [
                'label' => 'Тип нарушения',
                'value' => fn($model) => ViolationType::findOne($model->type_id)->type_name ?? null,
            ],
            [
                'label' => 'Стоимость',
                'value' => fn($model) => ViolationType::findOne($model->type_id)->cost ?? null,
            ],
            'date',
            'is_payed:boolean',
        ],
    ]) ?>

</div>
