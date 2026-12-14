<?php

namespace webzop\notifications\model;

use webzop\notifications\Module;

/**
 * Base de los modelos de la librería: usan la conexión definida en el parámetro 'db' del módulo.
 */
abstract class BaseActiveRecord extends \yii\db\ActiveRecord
{
    public static function getDb()
    {
        return Module::getConnection();
    }
}
