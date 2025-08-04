<?php

namespace App\Http\Controllers;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use App\Models\Consulta;
use App\Models\Cita;
use App\Models\Doctor;
use App\Models\Paciente;
use App\Models\Consulta_Medicamento;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;


class ReporteController extends Controller
{
    /**
     * Genera un PDF con los detalles de una consulta médica.
     *
     */
    public function reportePrueba(int $id){
        $consulta=Consulta::where('id',$id)->first();
        $cita=Cita::where('id',$consulta->idCita)->first();
        $doctor=Doctor::where('idDoctor',$cita->idDoctor)->first();
        $paciente=Paciente::where('idPaciente',$cita->idPaciente)->first();
        $medicamentos=Consulta_Medicamento::where('idConsulta',$consulta->id)->get();
        $consulta->paciente=$paciente->nombrePaciente.' '.$paciente->apellidoPaciente;
        $consulta->doctor=$doctor->nombreDoctor.' '.$doctor->apellidoDoctor;
        $consulta->idDoctor=$doctor->idDoctor;
        $consulta->edadPaciente=Carbon::parse($paciente->fechaNacimiento)->age;
        $darlin='Hold my hand';
        $path = public_path('img/iconoNav.png');
        $type = pathinfo($path, PATHINFO_EXTENSION);
        $data = File::get($path);
        $base64Logo = 'data:image/' . $type . ';base64,' . base64_encode($data);

        $pdf = Pdf::setPaper([0, 0, 380, 590], 'landscape')
            ->setOptions(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true])
            ->loadView('reportes.consulta', [
                'consulta' => $consulta,
                'medicamentos' => $medicamentos,
                'logo' => $base64Logo 
            ]);

        return $pdf->stream();
    }
   /**
     * Genera la boleta PDF de una cita médica.
     *
     */

    public function boletaCita(int $id){
        $cita=Cita::where('id',$id)->first();
        $consulta=Consulta::where('idCita',$id)->first();
        $cita=Cita::where('id',$consulta->idCita)->first();
        $doctor=Doctor::where('idDoctor',$cita->idDoctor)->first();
        $paciente=Paciente::where('idPaciente',$cita->idPaciente)->first();
        $medicamentos=Consulta_Medicamento::where('idConsulta',$consulta->id)->get();
        $consulta->paciente=$paciente->nombrePaciente.' '.$paciente->apellidoPaciente;
        $consulta->doctor=$doctor->nombreDoctor.' '.$doctor->apellidoDoctor;
        $consulta->idDoctor=$doctor->idDoctor;
        $consulta->edadPaciente=Carbon::parse($paciente->fechaNacimiento)->age;
        $path = public_path('img/inveLogo.png');
        $type = pathinfo($path, PATHINFO_EXTENSION);
        $data = File::get($path);
        $base64Logo = 'data:image/' . $type . ';base64,' . base64_encode($data);

        $pdf = Pdf::setPaper([0, 0, 380, 590], 'landscape')
            ->setOptions(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true])
            ->loadView('reportes.consulta', [
                'consulta' => $consulta,
                'medicamentos' => $medicamentos,
                'logo' => $base64Logo 
            ]);

        return $pdf->stream();
    }
/**
     * Genera un reporte PDF de los medicamentos más utilizados.
     *
     */
    public function reporteMedicamentosMasUsados()
{
    $medicamentos = \DB::table('consulta__medicamentos as cm')
        ->join('medicamentos as m', 'm.id', '=', 'cm.idMedicamento')
        ->select('m.nombreMedicamento', \DB::raw('SUM(cm.cantidad) as total_usado'))
        ->groupBy('cm.idMedicamento', 'm.nombreMedicamento')
        ->orderByDesc('total_usado')
        ->get();

    $fecha = Carbon::now()->format('d/m/Y');
    $generadoPor = auth()->user() ? auth()->user()->name : 'Sistema';

    $path = public_path('img/inveLogo.png'); 
    $type = pathinfo($path, PATHINFO_EXTENSION);
    $data = File::get($path);
    $base64Logo = 'data:image/' . $type . ';base64,' . base64_encode($data);

    $pdf = Pdf::setPaper('letter', 'portrait')
        ->setOptions(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true])
        ->loadView('reportes.medicamentos_cantidad', [
            'medicamentos' => $medicamentos,
            'fecha' => $fecha,
            'usuario' => $generadoPor,
            'logo' => $base64Logo
        ]);

    return $pdf->stream('reporte_medicamentos.pdf');
}
/**
     * Genera un reporte PDF del stock de medicamentos en orden ascendente.
     *
     * @return \Illuminate\Http\Response
     */
public function reporteStockAscendente()
{
    $medicamentos = \App\Models\Medicamentos::orderBy('stock', 'asc')->get();

    $fecha = \Carbon\Carbon::now()->format('d/m/Y');
    $usuario = auth()->user() ? auth()->user()->name : 'Sistema';

    $path = public_path('img/inveLogo.png');
    $type = pathinfo($path, PATHINFO_EXTENSION);
    $data = File::get($path);
    $base64Logo = 'data:image/' . $type . ';base64,' . base64_encode($data);

    $pdf = Pdf::setPaper('letter', 'portrait')
        ->setOptions(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true])
        ->loadView('reportes.reporte_stock_medicamentos', [
            'medicamentos' => $medicamentos,
            'fecha' => $fecha,
            'usuario' => $usuario,
            'logo' => $base64Logo
        ]);

    return $pdf->stream('reporte_stock_medicamentos.pdf');
}


public function historialEnfermedades()
{
    $mesActual = \Carbon\Carbon::now()->month;
    $añoActual = \Carbon\Carbon::now()->year;

    $usuario = auth()->user();
    $enfermedades=DB::table('citas as ci')
    ->join('consultas as co','ci.id','=','co.idCita')
    ->join('doctors as dc','dc.idDoctor','=','ci.idDoctor')
    ->join('enfermedades_consultas as ec','co.id','=','ec.idConsulta')
    ->join('enfermedads as e','ec.idEnfermedad','=','e.id')
    ->where('ci.idPaciente',$usuario->dni)
    ->select('e.enfermad','e.sintomas','dc.nombreDoctor','dc.apellidoDoctor',DB::raw('MAX(ec.created_at) as fechaUltima'))
    ->groupBy('e.enfermad', 'e.sintomas', 'dc.nombreDoctor', 'dc.apellidoDoctor')
    ->orderBy('fechaUltima', 'desc')
    ->get();


    $fecha = \Carbon\Carbon::now()->format('d/m/Y');

    $path = public_path('img/inveLogo.png');
    $type = pathinfo($path, PATHINFO_EXTENSION);
    $data = \File::get($path);
    $base64Logo = 'data:image/' . $type . ';base64,' . base64_encode($data);

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::setPaper('letter', 'portrait')
        ->setOptions(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true])
        ->loadView('reportes.historialEnfermedades', [
            'enfermedades' => $enfermedades,
            'fecha' => $fecha,
            'usuario' => $usuario,
            'logo' => $base64Logo
        ]);

    return $pdf->stream('enfermedades_mes.pdf');
}


 /**
     * Genera un PDF con las enfermedades más frecuentes en el mes actual.
     *
     */
public function enfermedadesMesActualPDF()
{
    $mesActual = \Carbon\Carbon::now()->month;
    $añoActual = \Carbon\Carbon::now()->year;

    $enfermedades = DB::table('consultas')
        ->join('enfermedades_consultas', 'consultas.id', '=', 'enfermedades_consultas.idConsulta')
        ->join('enfermedads', 'enfermedades_consultas.idEnfermedad', '=', 'enfermedads.id')
        ->select('enfermedads.enfermad', DB::raw('COUNT(*) as total'))
        ->whereMonth('consultas.created_at', $mesActual)
        ->whereYear('consultas.created_at', $añoActual)
        ->groupBy('enfermedads.enfermad')
        ->orderByDesc('total')
        ->limit(5)
        ->get();

    $fecha = \Carbon\Carbon::now()->format('d/m/Y');
    $usuario = auth()->user() ? auth()->user()->name : 'Sistema';

    $path = public_path('img/inveLogo.png');
    $type = pathinfo($path, PATHINFO_EXTENSION);
    $data = \File::get($path);
    $base64Logo = 'data:image/' . $type . ';base64,' . base64_encode($data);

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::setPaper('letter', 'portrait')
        ->setOptions(['isHtml5ParserEnabled' => true, 'isRemoteEnabled' => true])
        ->loadView('reportes.enfermedades_mes', [
            'enfermedades' => $enfermedades,
            'fecha' => $fecha,
            'usuario' => $usuario,
            'logo' => $base64Logo
        ]);

    return $pdf->stream('enfermedades_mes.pdf');
}

/**
     * Genera un PDF con los doctores que más han atendido en el mes actual.
     *
     */

public function reporteDoctores()
{
    $mesActual = Carbon::now()->month;

    $doctores = \DB::table('citas')
        ->join('doctors', 'citas.idDoctor', '=', 'doctors.idDoctor')
        ->select(
            'doctors.nombreDoctor',
            'doctors.apellidoDoctor',
            \DB::raw('COUNT(citas.id) as total')
        )
        ->whereMonth('citas.created_at', $mesActual)
        ->groupBy('doctors.idDoctor', 'doctors.nombreDoctor', 'doctors.apellidoDoctor')
        ->orderByDesc('total')
        ->get();

    $fecha = Carbon::now()->format('d/m/Y');
    $usuario = Auth::user()->name ?? 'Admin';
    $logo = public_path('img/inveLogo.png');

    $pdf = Pdf::loadView('reportes.doctores_mes', compact('doctores', 'fecha', 'usuario', 'logo'));
    return $pdf->stream('doctores_mes.pdf');
}
}
