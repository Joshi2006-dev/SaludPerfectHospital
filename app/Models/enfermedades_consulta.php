<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
/**
 * Modelo enfermedades_consulta
 * 
 * Representa la relación entre consultas y enfermedades.
 * Esta tabla actúa como tabla pivote para la relación muchos a muchos.
 * 
 * Características principales:
 * - Tabla asociada: 'enfermedades_consultas'
 * - Clave primaria compuesta: ['idConsulta', 'idEnfermedad']
 * - Sin incremento automático
 * - Campos asignables masivamente: idConsulta, idEnfermedad
 */
class enfermedades_consulta extends Model
{
    /**
     * Nombre de la tabla en la base de datos.
     *
     */
    protected $table = 'enfermedades_consultas';
     /**
     * Clave primaria compuesta de la tabla.
     * Nota: Eloquent no soporta claves compuestas nativamente, se requiere manejo personalizado.
     *
     */
    protected $primaryKey = ['idConsulta', 'idEnfermedad'];
     /**
     * Indica que no hay incremento automático en la clave primaria.
     *
     */
    public $incrementing = false;
 /**
     * Atributos asignables masivamente.
     *
     */
    protected $fillable = [
    'idConsulta',
    'idEnfermedad'
    ];

}
