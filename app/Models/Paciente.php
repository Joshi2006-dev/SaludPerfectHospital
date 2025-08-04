<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Sexo;
use App\Models\User;
use App\Models\Cita; // Importa el modelo Cita

class Paciente extends Model
{
    use HasFactory;
    
    protected $table = 'pacientes';
    protected $primaryKey = 'idPaciente';
    public $incrementing = false;
    protected $keyType = 'string';

    // CAMPOS QUE PUEDEN SER LLENADOS MASIVAMENTE
    protected $fillable = [
        'idPaciente',
        'idUsuario',
        'dni',
        'nombrePaciente', // He corregido el nombre para que coincida con la migración
        'apellidoPaciente', // He corregido el nombre para que coincida con la migración
        'idSexo',
        'fecha_nacimiento',
        'telefono',
        'direccion',
    ];

    // Relación: Un paciente tiene un tipo de sexo
    public function sexo()
    {
        return $this->belongsTo(Sexo::class, 'idSexo', 'id');
    }

    // Relación: Un paciente pertenece a un usuario
    public function user()
    {
        return $this->belongsTo(User::class, 'idUsuario');
    }
    
    // Relación: Un paciente tiene muchas citas
    public function citas()
    {
        return $this->hasMany(Cita::class, 'idPaciente', 'idPaciente');
    }

    /**
     * Método para obtener las iniciales del paciente para el avatar.
     * Utiliza las propiedades 'nombrePaciente' y 'apellidoPaciente' de tu migración.
     */
    public function initials()
    {
        $nombre = explode(' ', $this->nombrePaciente);
        $apellido = explode(' ', $this->apellidoPaciente);
        
        $inicialNombre = $nombre[0][0] ?? '';
        $inicialApellido = $apellido[0][0] ?? '';
        
        return strtoupper($inicialNombre . $inicialApellido);
    }
}
