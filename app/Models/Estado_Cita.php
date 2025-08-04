<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
/**
 * Modelo Estado_Cita
 * 
 * Representa los posibles estados de una cita médica.
 * 
 * Configuración principal:
 * - Tabla asociada: 'estado__citas'
 * - Llave primaria: 'idEstado' (string, no auto-incrementable)
 */
class Estado_Cita extends Model
{
    
    /**
     * Nombre de la tabla en la base de datos.
     *
     */
    protected $table = 'estado__citas'; 
        /**
     * Nombre de la llave primaria.
     *
     */
    protected $primaryKey = 'idEstado'; 
    /**
     * Indica que la llave primaria no es auto-incrementable.
     *
     */
    public $incrementing = false;
    
    /**
     * Tipo de dato de la llave primaria.
     *
     */
    protected $keyType='string';
    
}
