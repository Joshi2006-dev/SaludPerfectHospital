<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Medicamentos;
use Illuminate\Support\Str;
class MedicamentoController extends Controller
{/**
     * Mostrar listado de medicamentos.
     */
    public function index()
    {
      $med = Medicamento::all();
        return view('medicamentos.medicamento', compact('medicamentos'));
    }

 

     /**
     * Guardar un nuevo medicamento.
     */
    public function store(Request $request)
    {

    
        $med=new Medicamentos();
        $med->nombreMedicamento = strtoupper($request->get('mnombre'));
        $med->unidad= strtoupper($request->get('munidad'));
        $med->stock = intval($request->get('mstock'));
        $med->talla= strtoupper($request->get('mtalla'));
        $med->recomendaciones= strtoupper($request->get('mrecomendaciones'));
        $med->estadoUso=1;
        $med->save();
        return redirect('/medicamento ');
    }

     /**
     * Actualizar un medicamento existente.
     */
   public function update(Request $request, string $id)
{
    $medicamento=Medicamentos::find($id);
    $medicamento->nombreMedicamento = strtoupper($request->get('enombre'));
    $medicamento->unidad = strtoupper($request->get('eunidad'));
    $medicamento->talla = strtoupper($request->get('etalla'));
    $medicamento->stock = strtoupper($request->get('estock'));
    $medicamento->recomendaciones = strtoupper($request->get('erecomendaciones')); 
    $medicamento->save();
    return redirect('/medicamento');
}

     /**
     * Cambiar estado activo/inactivo.
     */

    public function cambiarEstado($id)
{
    $medicamento = Medicamentos::findOrFail($id);
    $medicamento->estadoUso = $medicamento->estadoUso == 1 ? 0 : 1;
    $medicamento->save();

    return redirect()->back()->with('success', 'Estado actualizado');
}

}
