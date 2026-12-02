<?php

use app\models\Violation;
use app\models\ViolationType;
use app\models\Car;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\ViolationSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Нарушения';
$this->params['breadcrumbs'][] = $this->title;

?>
<div class="violation-index">

    <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Добавить нарушение', ['create'], ['class' => 'btn btn-success']) ?>
    </p>

    <?php // echo $this->render('_search', ['model' => $searchModel]); ?>

    <?= GridView::widget([
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],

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
            [
                'class' => ActionColumn::className(),
                'urlCreator' => function ($action, Violation $model, $key, $index, $column) {
                    return Url::toRoute([$action, 'id' => $model->id]);
                }
            ],
        ],
    ]); ?>


</div>
