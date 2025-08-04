<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
/**
 * Modelo Enfermedad
 * 
 * Representa la entidad "enfermedad" en la base de datos.
 * 
 * Configuraciones principales:
 * - Tabla asociada: 'enfermedads'
 * - Llave primaria: 'id' (string, no auto-incrementable)
 */
class Enfermedad extends Model
{
      /**
     * Nombre de la tabla asociada en la base de datos.
      */
    protected $table = 'enfermedads'; 
        /**
     * Nombre de la llave primaria de la tabla.
     *
     */
    protected $primaryKey = 'id';
      /**
     * Indica que la llave primaria no es auto-incrementable.
     *
     */
    public $incrementing = false;
        /**
     * Tipo de dato de la llave primaria.
     *
     */
    protected $keyType = 'string';
}
