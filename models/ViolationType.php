<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "violation_types".
 *
 * @property int $id
 * @property string $type_name
 */
class ViolationType extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'violation_types';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['type_name'], 'required'],
            [['type_name'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'Номер',
            'type_name' => 'Вид',
        ];
    }

}
