<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cita;
use App\Models\Doctor;
use App\Models\Paciente;
use App\Models\Especialidad;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
/**
 * Controlador para la gestión de citas médicas,
 * incluyendo la visualización, creación y listado de citas.
 */
class CitaController extends Controller
{
     /**
     * Muestra el formulario para agendar una cita.
     * 
     * Obtiene las especialidades activas y doctores disponibles para mostrar en la vista.
     *
     */
    public function index()
    {
        $especialidades = Especialidad::where('estadoUso', 1)->get();
        $doctores = Doctor::with('especialidad', 'sexo')->get();

        return view('agendarCita.agendarcita', compact('especialidades', 'doctores'));
    }

        /**
     * Guarda una nueva cita en la base de datos.
     * 
     * Valida la información recibida y verifica que:
     * - El paciente exista.
     * - No se pueda agendar cita consigo mismo.
     * - No haya conflictos de horario para el paciente ni para el doctor.
     * 
     * Luego crea la cita con estado pendiente (idEstado = 1).
     *
     */
    public function guardar(Request $request)
    {
        $request->validate([
            'idDoctor' => 'required|string',
            'motivo' => 'required|string',
            'fechaCita' => 'required|date|after_or_equal:today|before_or_equal:' . Carbon::now()->addDays(14)->format('Y-m-d'),
            'horaInicio' => 'required',
            'horaFin' => 'required',
        ]);
        $user=auth()-> user();
        $idPaciente = $user->dni;

        $paciente = Paciente::find($idPaciente);
        if (!$paciente) {
            return back()->withErrors(['idPaciente' => 'Este paciente no existe'])->withInput();
        }

        if ((string)$idPaciente === (string)$request->idDoctor) {
            return back()->withErrors(['idPaciente' => 'No puedes agendar una cita contigo mismo'])->withInput();
        }
        // Verifica conflicto de citas para el paciente
        $existeCitaPaciente = Cita::where('idPaciente', $idPaciente)
            ->where('fechaCita', $request->fechaCita)
            ->where(function ($q) use ($request) {
                $q->whereBetween('horaInicio', [$request->horaInicio, $request->horaFin])
                    ->orWhereBetween('horaFin', [$request->horaInicio, $request->horaFin]);
            })->exists();

        if ($existeCitaPaciente) {
            return back()->withErrors(['horaInicio' => 'Ya tienes una cita en ese horario'])->withInput();
        }
        // Verifica conflicto de citas para el doctor
        $existeCitaDoctor = Cita::where('idDoctor', $request->idDoctor)
            ->where('fechaCita', $request->fechaCita)
            ->where(function ($q) use ($request) {
                $q->whereBetween('horaInicio', [$request->horaInicio, $request->horaFin])
                    ->orWhereBetween('horaFin', [$request->horaInicio, $request->horaFin]);
            })->exists();

        if ($existeCitaDoctor) {
            return back()->withErrors(['horaInicio' => 'El doctor ya tiene una cita en ese horario'])->withInput();
        }
        // Crea y guarda la nueva cita con estado pendiente (idEstado = 1)
        $nuevaCita = new Cita();
        $nuevaCita->idDoctor = $request->idDoctor;
        $nuevaCita->idPaciente = $idPaciente;
        $nuevaCita->motivo = $request->motivo;
        $nuevaCita->fechaCita = $request->fechaCita;
        $nuevaCita->horaInicio = $request->horaInicio;
        $nuevaCita->horaFin = $request->horaFin;
        $nuevaCita->idEstado = 1;
        $nuevaCita->save();

        return redirect('/mis-citas')
        ->with('success', 'Cita agendada correctamente');
    }
  /**
     * Muestra todas las citas del paciente dado, ordenadas por fecha descendente.
     *
     */
    public function misCitas()
    {
        $hoy = Carbon::today('America/Tegucigalpa')->toDateString();

        $user=auth()->user();
        $citas = Cita::with('doctor.especialidad')
        ->where('idPaciente', $user->dni)
        ->where('idEstado',1)
        ->whereDate('fechaCita','>=',$hoy)
        ->orderBy('fechaCita', 'desc')
        ->get();
        
        $citasAtendidas = Cita::with('doctor.especialidad')
        ->where('idPaciente', $user->dni)
        ->where('idEstado',2)
        ->orderBy('fechaCita', 'desc')
        ->get();

        $citasCanceladas = Cita::with('doctor.especialidad')
        ->where('idPaciente', $user->dni)
        ->where('idEstado',3)
        ->orderBy('fechaCita', 'desc')
        ->get();

        $citasPerdidas = Cita::with('doctor.especialidad')
        ->where('idPaciente', $user->dni)
        ->where('idEstado',1)
        ->whereDate('fechaCita','<',$hoy)
        ->orderBy('fechaCita', 'desc')
        ->get();

        return view('agendarCita.index')
        ->with('citas',$citas)
        ->with('citasAtendidas',$citasAtendidas)
        ->with('citasCanceladas',$citasCanceladas)
        ->with('citasPerdidas',$citasPerdidas)
        ->with('idPaciente');
    }

    public function cancelarCita(Request $request){
        $cita=Cita::find($request->get('idCitaC'));
        $cita->idEstado=3;
        $cita->save();
        return back()->with('success','Se ha cancelado la cita');
    }
}
