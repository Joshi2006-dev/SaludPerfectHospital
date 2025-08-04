<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Paciente;
use App\Models\Doctor; // Importar el modelo Doctor

class Cita extends Model
{
    // Aquí se establecen las relaciones.

    /**
     * Relación: una cita pertenece a un paciente.
     */
    public function paciente()
    {
        return $this->belongsTo(Paciente::class, 'idPaciente', 'idPaciente');
    }

    /**
     * Relación: una cita pertenece a un doctor.
     */
    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'idDoctor', 'idDoctor');
    }

    /**
     * Relación: una cita tiene una consulta.
     */
    public function consulta()
    {
        return $this->hasOne(Consulta::class, 'idCita', 'id');
    }
}
