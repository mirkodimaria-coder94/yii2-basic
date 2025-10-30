<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%italian_regions}}`.
 */
class m251030_082745_create_italian_regions_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%italian_regions}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(100)->notNull(),
            'istat_code' => $this->string(10)->notNull()->unique(),
        ]);

        // Insert Italian regions data
        $this->batchInsert('{{%italian_regions}}', ['name', 'istat_code'], [
            ['Piemonte', '01'],
            ['Valle d\'Aosta', '02'],
            ['Lombardia', '03'],
            ['Trentino-Alto Adige', '04'],
            ['Veneto', '05'],
            ['Friuli-Venezia Giulia', '06'],
            ['Liguria', '07'],
            ['Emilia-Romagna', '08'],
            ['Toscana', '09'],
            ['Umbria', '10'],
            ['Marche', '11'],
            ['Lazio', '12'],
            ['Abruzzo', '13'],
            ['Molise', '14'],
            ['Campania', '15'],
            ['Puglia', '16'],
            ['Basilicata', '17'],
            ['Calabria', '18'],
            ['Sicilia', '19'],
            ['Sardegna', '20'],
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%italian_regions}}');
    }
}
