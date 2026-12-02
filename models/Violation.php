<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "violations".
 *
 * @property int $id
 * @property int $car_id
 * @property int $type_id
 * @property string $date
 * @property int $is_payed
 */
class Violation extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'violations';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['is_payed'], 'default', 'value' => 0],
            [['car_id', 'type_id'], 'required'],
            [['car_id', 'type_id', 'is_payed'], 'integer'],
            [['date'], 'safe'],
            ['date', 'default', 'value' => date('Y-m-d')],

        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'Номер',
            'car_id' => 'Автомобиль',
            'type_id' => 'Вид',
            'date' => 'Дата',
            'is_payed' => 'Оплачено',
        ];
    }

}
