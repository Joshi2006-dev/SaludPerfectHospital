<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Cita;
use App\Models\Enfermedad;
use App\Models\User;

/**
 * Modelo que representa una consulta médica realizada a un paciente.
 * Cada consulta está vinculada a una cita y puede contener un diagnóstico.
 */
class Consulta extends Model
{
    // Atributos que pueden asignarse de forma masiva
    protected $fillable = [
    'idCita',
    'diagnostico',
    ];

    /**
     * Relación: una consulta pertenece a una cita médica.
     */
    public function cita()
    {
        return $this->belongsTo(Cita::class, 'idCita', 'id');
    }

    public function enfermedades()
    {
        return $this->belongsToMany(
            Enfermedad::class, 
            'enfermedades_consultas', 
            'idConsulta', 
            'idEnfermedad'
        );
    }
}
