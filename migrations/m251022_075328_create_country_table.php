<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%country}}`.
 */
class m251022_075328_create_country_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%country}}', [
            'id' => $this->primaryKey(),
            'code' => $this->string(3)->notNull()->unique(),
            'name' => $this->string(100)->notNull(),
            'population' => $this->integer()->notNull(),
            'created_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'),
        ]);

        $this->batchInsert('{{%country}}', ['code', 'name', 'population'], [
            ['IT', 'Italy', 59554023],
            ['FR', 'France', 67399000],
            ['DE', 'Germany', 83166711],
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%country}}');
    }
}
