<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%violation_types}}`.
 */
class m261129_082229_create_violation_types_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%violation_types}}', [
            'id' => $this->primaryKey(),
            'type_name' => $this->string()->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%violation_types}}');
    }
}
