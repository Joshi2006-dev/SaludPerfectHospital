<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use RobotUsers\EloquentCompositePrimaryKeys\HasCompositePrimaryKey;
use App\Models\Medicamentos;
use App\Models\Enfermedad;

/**
 * Modelo Medicamento_Recomendado
 * 
 * Representa la relación entre enfermedades y medicamentos recomendados para ellas.
 * Esta tabla funciona como pivote con clave primaria compuesta.
 * 
 * Configuración principal:
 * - Tabla asociada: 'medicamento__recomendados'
 * - Clave primaria compuesta: ['idEnfermedad', 'idMedicamento']
 * - Sin incremento automático
 * 
 * Relaciones:
 * - enfermedad: relación belongsTo con Enfermedad
 * - medicamento: relación belongsTo con Medicamentos
 */
class Medicamento_Recomendado extends Model
{     /**
     * Nombre de la tabla en la base de datos.
     *
     */
    protected $table = 'medicamento__recomendados';
     /**
     * Clave primaria compuesta de la tabla.
     * Nota: Laravel Eloquent no soporta compuestas nativamente, se usa paquete externo.
     *
     */
    protected $primaryKey = ['idEnfermedad', 'idMedicamento'];
     /**
     * Indica que no hay incremento automático en la clave primaria.
     *
     */
    public $incrementing = false;
/**
     * Relación con el modelo Medicamentos.
     *
     */
    public function enfermedad()
    {
        return $this->belongsTo(Enfermedad::class, 'idEnfermedad', 'id');
    }

    public function medicamento()
    {
        return $this->belongsTo(Medicamento::class, 'idMedicamento', 'id');
    }
    
}
