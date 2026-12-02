<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%cars}}`.
 */
class m261129_082208_create_cars_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%cars}}', [
            'id' => $this->primaryKey(),
            'number' => $this->string()->notNull()->unique(),
            'brand' => $this->string()->notNull(),
            'owner_name' => $this->string()->notNull(),
            'owner_surname' => $this->string()->notNull(),
            'owner_patronymic' => $this->string()->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%cars}}');
    }
}
