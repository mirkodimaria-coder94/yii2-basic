<?php

namespace app\modules\regions\models;

use Yii;

/**
 * This is the model class for table "italian_regions".
 *
 * @property int $id
 * @property string $name
 * @property string $istat_code
 */
class ItalianRegion extends \yii\db\ActiveRecord
{


    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'italian_regions';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'istat_code'], 'required'],
            [['name'], 'string', 'max' => 100],
            [['istat_code'], 'string', 'max' => 10],
            [['istat_code'], 'unique'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'istat_code' => 'Istat Code',
        ];
    }
}
