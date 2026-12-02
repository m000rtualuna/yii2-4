<?php

use yii\db\Migration;

class m261201_113118_add_cost_to_violation_types extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('{{%violation_types}}',
            'cost', $this->integer()->defaultValue(0));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m261201_113118_add_cost_to_violation_types cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m261201_113118_add_cost_to_violation_types cannot be reverted.\n";

        return false;
    }
    */
}
