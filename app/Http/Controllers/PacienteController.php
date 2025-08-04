<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paciente;
use App\Models\Cita;
use App\Models\Consulta;
use App\Models\Enfermedad;
use App\Models\User;
use App\Models\Doctor;
use Illuminate\Support\Facades\DB;

class PacienteController extends Controller
{
    /**
     * Almacenar un nuevo paciente en la base de datos.
     */
    public function store(Request $request)
    {
        $dPaciente = new Paciente();
        $dPaciente->idPaciente = $request->get('idPacienteC');
        $dPaciente->idSexo = $request->get('sexoC');
        $dPaciente->nombrePaciente = strtoupper($request->get('nombreC'));
        $dPaciente->apellidoPaciente = strtoupper($request->get('apellidoC'));
        $dPaciente->fechaNacimiento = $request->get('fechanC');
        $dPaciente->telefono = $request->get('telefonoC');
        $dPaciente->direccion = strtoupper($request->get('direccionC'));
        if (!$dPaciente->save()) {
            return redirect()->back()->with('error', 'No se pudo crear el registro');
        }
        return redirect()->back()->with('success', 'Se ha agregado un nuevo paciente');
    }

    /**
     * Muestra la lista de diagnósticos de un paciente autenticado.
     */
public function verDiagnosticos()
{
    $dniUsuario = auth()->user()->dni;
    $paciente = Paciente::where('idPaciente', $dniUsuario)->first();

    if (!$paciente) {
        return redirect()->route('home')->with('error', 'No se encontró el perfil de paciente.');
    }

    // Obtener la consulta más reciente con enfermedades y doctor
    $consulta = Consulta::whereHas('cita', function ($q) use ($paciente) {
        $q->where('idPaciente', $paciente->idPaciente);
    })
    ->with(['enfermedades', 'cita.doctor'])
    ->orderByDesc('created_at')
    ->first();

    return view('agendarCita.historialEnfermedades', compact('paciente', 'consulta'));
}




    public function historialPaciente()
    {
        $user = auth()->user();
        $historialEnfermedades=DB::table('citas as ci')
        ->join('consultas as co','ci.id','=','co.idCita')
        ->join('doctors as dc','dc.idDoctor','=','ci.idDoctor')
        ->join('enfermedades_consultas as ec','co.id','=','ec.idConsulta')
        ->join('enfermedads as e','ec.idEnfermedad','=','e.id')
        ->where('ci.idPaciente',$user->dni)
        ->select('e.enfermad','e.sintomas','dc.nombreDoctor','dc.apellidoDoctor',DB::raw('MAX(ec.created_at) as fechaUltima'))
        ->groupBy('e.enfermad', 'e.sintomas', 'dc.nombreDoctor', 'dc.apellidoDoctor')
        ->orderBy('fechaUltima', 'desc')
        ->get();
        return view('agendarCita.historialEnfermedades')
        ->with('historial',$historialEnfermedades)
        ->with('user',$user);
    }

    /**
     * Actualizar los datos de un paciente existente.
     */
    public function update(Request $request, string $idPaciente)
    {
        $dPaciente = Paciente::find($idPaciente);
        $dPaciente->idSexo = $request->get('sexoU');
        $dPaciente->nombrePaciente = strtoupper($request->get('nombreU'));
        $dPaciente->apellidoPaciente = strtoupper($request->get('apellidoU'));
        $dPaciente->fechaNacimiento = $request->get('fechanU');
        $dPaciente->telefono = $request->get('telefonoU');
        $dPaciente->direccion = strtoupper($request->get('direccionU'));
        $dPaciente->save();
        if (!$dPaciente->save()) {
            return redirect()->back()->with('error', 'No se han podido guardar los cambios');
        }
        return redirect()->back()->with('success', 'Se han guardado los cambios');
    }
}
