<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Sexo;
use App\Models\Especialidad;
use App\Models\User; // Importa el modelo User

/**
 * Representa un doctor en el sistema.
 * * Este modelo establece las relaciones con los modelos Sexo y Especialidad,
 * permitiendo acceder a la información relacionada del doctor.
 */
class Doctor extends Model
{
    /**
     * Nombre de la tabla asociada.
     *
     */
    protected $table = 'doctors'; 
    /**
     * Nombre de la clave primaria.
     *
     */
    protected $primaryKey = 'idDoctor'; 
    /**
     * Indica que la clave primaria no es autoincremental.
     *
     */
    public $incrementing = false;
    /**
     * Tipo de la clave primaria.
     *
     */
    protected $keyType='string';
    /**
     * Relación: un doctor pertenece a un sexo.
     *
     */
    public function sexo()
    {
        return $this->belongsTo(Sexo::class, 'idSexo', 'id');
    }
    
    /**
     * Relación: un doctor pertenece a una especialidad médica.
     *
     */
    public function especialidad()
    {
        return $this->belongsTo(Especialidad::class, 'idEspecialidad', 'id');
    }

    /**
     * Relación: un doctor tiene un usuario.
     * Asumimos que la tabla 'doctors' tiene una clave foránea 'user_id' que
     * se relaciona con la tabla 'users'. Si tu columna se llama de otra forma,
     * debes ajustar 'user_id' con el nombre de tu columna.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}
