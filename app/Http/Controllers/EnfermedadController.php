<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Enfermedad;
use Illuminate\Support\Str;
class EnfermedadController extends Controller
{ 
    /**
     * Mostrar listado de enfermedades.
     */
    public function index()
    {
                // Corrige el nombre de la variable a 'enfermedades' para usar en la vista
      $enfermedad = Enfermedad::all();
        return view('enfermedad.index', compact('enfermedades'));
    }

 /**
     * Guardar nueva enfermedad.
     */
    public function store(Request $request)
    {        
        $enfe = new Enfermedad();
        $enfe->id = $request->get('mid');
        $enfe->enfermad = strtoupper($request->get('menfermedad'));
        $enfe->sintomas= strtoupper($request->get('msintomas'));
        $enfe->estadoUso=1;
        $enfe->save();
       return redirect('/enfermedad');
    }

    

    /**
     * Actualizar enfermedad.
     */
    public function update(Request $request, string $id)
    {
          

    // Capitalizar
    $enfer = Enfermedad::where('id', $id)->first();
    $enfer->enfermad = strtoupper($request->get('eenfermedad'));
    $enfer->sintomas = strtoupper($request->get('esintomas'));
    $enfer->save();

    return redirect('/enfermedad');
    }
 /**
     * Cambiar estado (activo/inactivo).
     */
    public function cambiarEstado($id)
    {
        $enfer = Enfermedad::findOrFail($id);
        $enfer->estadoUso = !$enfer->estadoUso;
        $enfer->save();

        return redirect()->back()->with('success', 'Estado actualizado correctamente.');
    }

}
