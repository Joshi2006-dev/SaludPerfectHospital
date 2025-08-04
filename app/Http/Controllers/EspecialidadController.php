<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Especialidad;

class EspecialidadController extends Controller
{
      /**
     * Mostrar listado de especialidades.
     */
    public function index()
    {
        $especialidades = Especialidad::all();
        return view('especialidades.index', compact('especialidades'));
    }

   

    /**
     * Guardar nueva especialidad.
     */
    public function store(Request $request)
    {
        $especialidad = new Especialidad();
        $especialidad->especialidad = strtoupper($request->get('especialidad'));
        $especialidad->descripcion = strtoupper($request->get('descripcion'));
        $especialidad->save();

        return redirect('/especialidad');
    }

 /**
     * Actualizar especialidad.
     */
    public function update(Request $request, string $id)
    {
        $especialidad = Especialidad::find($id);
        $especialidad->especialidad = strtoupper($request->get('especialidad'));
        $especialidad->descripcion = strtoupper($request->get('descripcion'));
        $especialidad->save();

        return redirect('/especialidad');
    }
 /**
     * Cambiar estado (activo/inactivo).
     */

    public function cambiarEstado($id)
    {
        $especialidad = Especialidad::findOrFail($id);
        $especialidad->estadoUso = $especialidad->estadoUso == 1 ? 0 : 1;
        $especialidad->save();

        return redirect()->back()->with('success', 'Estado actualizado correctamente.');
    }




}
