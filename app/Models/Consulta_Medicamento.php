<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;
use App\Models\Consulta;
use App\Models\Medicamentos;

class Consulta_Medicamento extends Pivot
{

    protected $table = 'consulta__medicamentos';

    public $incrementing = false;

    protected $primaryKey = null;

    public $timestamps = false;


    protected $fillable = [
        'idConsulta',
        'idMedicamento',
        'dosis',       
        'cantidad'
    ];


    public function consulta()
    {
        return $this->belongsTo(Consulta::class, 'idConsulta', 'id');
    }


    public function medicamento()
    {
        return $this->belongsTo(Medicamentos::class, 'idMedicamento', 'id');
    }
}
