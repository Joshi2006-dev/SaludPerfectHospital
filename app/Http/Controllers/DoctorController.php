<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Doctor;
use App\Models\Paciente;
use App\Models\Consulta;
use App\Models\Enfermedad;
use App\Models\Medicamentos;
use App\Models\Consulta_Medicamento;
use App\Models\historialPaciente;
use App\Models\enfermedades_consulta;
use App\Models\Cita;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class DoctorController extends Controller
{
    // Lista las próximas citas activas del doctor autenticado para hoy y hora actual

    public function indexProxCita()
    {
        $user = auth()->user();
        $ahora = Carbon::now('America/Tegucigalpa')->format('H:i'); 
        $hoy = Carbon::today('America/Tegucigalpa')->toDateString();

        $citas = Cita::where('idDoctor', $user->dni)
        ->where('idEstado', 1)
        ->whereDate('fechaCita', $hoy)
        ->orderBy('horaInicio', 'asc')
        ->get();

        $citasDesH = Cita::where('idDoctor', $user->dni)
        ->where('idEstado', 1)
        ->whereDate('fechaCita', '>', $hoy)
        ->orderBy('fechaCita', 'asc')
        ->orderBy('horaInicio', 'asc')
        ->get();
        foreach ($citasDesH as $cita) {
            $cita->edad = Carbon::parse($cita->Paciente->fechaNacimiento)->age;
        }

        // Calcula edad de paciente para cada cita
        foreach ($citas as $cita) {
            $cita->edad = Carbon::parse($cita->Paciente->fechaNacimiento)->age;
        }

        return view('doctor.proximasConsultas', [
            'listac' => $citas,
            'proximasCitas'=>$citasDesH,
            'horaServidor' => $ahora,
            'fechaServidor' => $hoy
        ]);
    }


        // Lista las citas anteriores del doctor autenticado
    public function indexCitasAnteriores(){
        $ahora = Carbon::now('America/Tegucigalpa')->format('H:i'); 
        $hoy = Carbon::today('America/Tegucigalpa')->toDateString();
        $user=auth()->user();
        $citas=Cita::where('idDoctor',$user->dni)
        ->where('idEstado',2)
        ->orderBy('fechaCita','desc')
        ->get();

        foreach ($citas as $cita) {
            $cita->edad = Carbon::parse($cita->Paciente->fechaNacimiento)->age;
        }

        return view('doctor.consultasAnteriores')
        ->with('listac',$citas)
        ->with('horaServidor',$ahora)
        ->with('fechaServidor',$hoy);
    }
    // Muestra la vista para registrar consulta médica para una cita

    public function vistaConsulta(string $id)
    {
        $cita=Cita::find($id);
        $enfermedades=Enfermedad::where('estadoUso',1)->get();
        $medicamentos=Medicamentos::where('estadoUso',1)->get();
        $paciente=Paciente::where('idPaciente',$cita->idPaciente)->first();
        $historial=historialPaciente::where('idPaciente',$cita->idPaciente)->first();
        $paciente->edad=Carbon::parse($cita->Paciente->fechaNacimiento)->age;
        return view('doctor.consultas')
        ->with('cita',$cita)
        ->with('paciente',$paciente)
        ->with('historial',$historial)
        ->with('enfermedades',$enfermedades)
        ->with('medicamentos',$medicamentos);
    }


        // Guarda una nueva consulta médica, enfermedades y medicamentos relacionados
    public function guardarConsulta(Request $request){
        $medicamentos=json_decode($request->input('medicamentos_seleccionados'), true);
        $enfermedades=json_decode($request->input('enfermedades_seleccionadas'), true);

        $citaR=Cita::find($request->get('idCita'));
        $enfermedadesR=Enfermedad::where('estadoUso',1)->get();
        $medicamentosR=Medicamentos::where('estadoUso',1)->get();
        $pacienteR=Paciente::where('idPaciente',$citaR->idPaciente)->first();
        $historialR=historialPaciente::where('idPaciente',$citaR->idPaciente)->first();
        $pacienteR->edad=Carbon::parse($citaR->Paciente->fechaNacimiento)->age;
        // Crear nueva consulta
        $nuevaConsulta=Consulta::create([
            'idCita'=>$request->get('idCita'),
            'diagnostico'=>$request->get('diagnostico')
        ]);
        // Actualizar estado de la cita a finalizada (ejemplo: idEstado=2)
        Cita::where('id',$request->get('idCita'))->update(['idEstado'=>2]);
        // Guardar enfermedades asociadas a la consulta
        if (!empty($enfermedades)) {
            foreach ($enfermedades as $enfermedad) {
            $forEnfermedad = new enfermedades_consulta();
            $forEnfermedad->idConsulta = $nuevaConsulta->id;
            $forEnfermedad->idEnfermedad = $enfermedad['id'];
            $forEnfermedad->save();
            }
        }
        // Guardar medicamentos y actualizar stock
        if (!empty($medicamentos)) {
            foreach ($medicamentos as $medicamento) {
            $forMedicamento = new Consulta_Medicamento();
            $forMedicamento->idConsulta = $nuevaConsulta->id;
            $forMedicamento->idMedicamento = $medicamento['id'];
            $forMedicamento->dosis = $medicamento['dosis'];
            $forMedicamento->cantidad = $medicamento['cantidad'];
            $infoMedicamento=Medicamentos::find($medicamento['id']);
            $upStock=(($infoMedicamento->stock)-($medicamento['cantidad']));
            Medicamentos::where('id',$medicamento['id'])->update(['stock'=>$upStock]);
            $forMedicamento->save();
            }
        }
                // Redireccionar a la vista consulta con datos actualizados y mensaje de finalización
        return redirect()->route('doctor.consulta',['x'=>$request->get('idCita')])
        ->with('cita',$citaR)
        ->with('paciente',$pacienteR)
        ->with('historial',$historialR)
        ->with('enfermedades',$enfermedadesR)
        ->with('medicamentos',$medicamentosR)
        ->with('finalizado', true)
        ->with('idConsulta', $nuevaConsulta->id);
    }

    


        // Método para crear nuevo doctor (formulario -> store)
    public function store(Request $request)
    {
        $dDoctor=new Doctor();
        $dDoctor->idDoctor=$request->get('idDoctorC');
        $dDoctor->idSexo=$request->get('sexoC');
        $dDoctor->idEspecialidad=$request->get('espeC');
        $dDoctor->nombreDoctor=strtoupper($request->get('nombreC'));
        $dDoctor->apellidoDoctor=strtoupper($request->get('apellidoC'));
        $dDoctor->fechaNacimiento=$request->get('fechanC');
        $dDoctor->telefono=$request->get('telefonoC');
        $dDoctor->direccion=strtoupper($request->get('direccionC'));
        $dDoctor->save();
        return redirect('/tecnico/panel/indexDoctor');
    }

    
    // Actualiza datos de un doctor existente
    public function update(Request $request, string $id)
    {
        $dDoctor=Doctor::Where('idDoctor',$id)->first();
        $dDoctor->idDoctor=$request->get('idDoctorU');
        $dDoctor->idSexo=$request->get('sexoU');
        $dDoctor->idEspecialidad=$request->get('espeU');
        $dDoctor->nombreDoctor=strtoupper($request->get('nombreU'));
        $dDoctor->apellidoDoctor=strtoupper($request->get('apellidoU'));
        $dDoctor->fechaNacimiento=$request->get('fechanU');
        $dDoctor->telefono=$request->get('telefonoU');
        $dDoctor->direccion=strtoupper($request->get('direccionU'));
        $dDoctor->save();
        return redirect('/tecnico/panel/indexDoctor');
    }
    
}
