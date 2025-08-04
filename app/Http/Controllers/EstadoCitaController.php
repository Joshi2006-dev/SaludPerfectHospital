<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Estado_Cita;

class EstadoCitaController extends Controller
{
    /**
     * Mostrar listado de estados de cita.
     */
    public function index()
    {
        $estados = Estado_Cita::all();
        return view('estadoCitas.index', compact('estados'));
    }

    /**
     * Guardar nuevo estado.
     */
    public function store(Request $request)
    {
        $estado = new Estado_Cita();
        $estado->estado = strtoupper($request->get('estado'));
        $estado->save();

        return redirect('/estadoCitas');
    }


     /**
     * Actualizar estado existente.
     */
    public function update(Request $request, string $id)
    {
        $estado = Estado_Cita::where('idEstado', $id)->first();
        $estado->estado = $request->get('estado');
        $estado->save();

        return redirect('/estadoCitas');
    }

    
}
