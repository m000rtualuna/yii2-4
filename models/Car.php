<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "cars".
 *
 * @property int $id
 * @property string $number
 * @property string $brand
 * @property string $owner_name
 * @property string $owner_surname
 * @property string $owner_patronymic
 */
class Car extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'cars';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['number', 'brand', 'owner_name', 'owner_surname', 'owner_patronymic'], 'required'],
            [['number', 'brand', 'owner_name', 'owner_surname', 'owner_patronymic'], 'string', 'max' => 255],
            [['number'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'Номер',
            'number' => 'Номер автомобиля',
            'brand' => 'Бренд',
            'owner_name' => 'Имя владельца',
            'owner_surname' => 'Фамилия владельца',
            'owner_patronymic' => 'Отчество владельца',
        ];
    }

}
