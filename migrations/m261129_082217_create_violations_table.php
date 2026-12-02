<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%violations}}`.
 */
class m261129_082217_create_violations_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%violations}}', [
            'id' => $this->primaryKey(),
            'car_id' => $this->integer()->notNull(),
            'type_id' => $this->integer()->notNull(),
            'date' => $this->date()->notNull(),
            'is_payed' => $this->integer()->notNull()->defaultValue(0),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%violations}}');
    }
}
