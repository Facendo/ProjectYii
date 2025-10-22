<?php

namespace app\models;

use yii\base\Model;
use yii\db\ActiveRecord;

/**
 * This is the model class for table "post".
 *
 * @property int $id
 * @property string $name
 * @property string $created_at
 */
class Post extends ActiveRecord
{
    // ELIMINADA: La línea 'public $name;' para que ActiveRecord funcione correctamente

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'post';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            // CRÍTICO: Asegura que el campo 'name' no esté vacío.
            [['name'], 'required'], 
            
            // Permite que created_at se cargue (idealmente usa TimestampBehavior)
            [['created_at'], 'safe'],
            
            [['name'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Nombre del Post', // Etiqueta descriptiva
            'created_at' => 'Fecha de Creación',
        ];
    }
}

