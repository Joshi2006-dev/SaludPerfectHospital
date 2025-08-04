<?php
use App\Livewire\Settings\Appearance;
use App\Livewire\Settings\Password;
use App\Livewire\Settings\Profile;
use App\Livewire\Tecnico\RegistrarUsuario;
use App\Http\Controllers\TecnicoController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\EspecialidadController;
use App\Http\Controllers\MedicamentoController;
use App\Http\Controllers\EnfermedadController;
use App\Http\Controllers\EstadoCitaController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\CitaController;

use App\Models\Sexo;
use App\Models\Especialidad;
use App\Models\Enfermedad;
use App\Models\Medicamentos;
use App\Models\Estado_Cita;
use App\Models\Doctor;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\App; 
use Barryvdh\DomPDF\Facade\Pdf;


// Rutas para vistas simples de prueba o inicio
Route::get('/', function () {
    $doctor=Doctor::take(4)->get();
    return view('welcome')->with('doctores',$doctor);
})->name('home');

Route::get('/casa', function () {
    return view('Inicio');
})->name('Inicio');

Route::get('/asa', function () {
    return view('tecnico.usuarioAsignacion');
});

Route::get('/menuReportes', function () {
    return view('reportes.reporteIndex');
});

// Rutas para registro y login (autenticación)
Route::get('/registrarse', [AccountController::class, 'showRegister'])->name('register.show');
Route::post('/registrarse', [AccountController::class, 'processRegister'])->name('register.process');

Route::get('/log-in', [AccountController::class, 'showLogin'])->name('login.show');
Route::post('/log-in', [AccountController::class, 'processLogin'])->name('login.process');

Route::get('/protected', [AccountController::class, 'protected'])->middleware('auth');

Route::post('/verificar-dni-correo', [AccountController::class, 'verificarDniCorreo']);
Route::put('/cambiar-clave', [AccountController::class, 'actualizarClave']);
Route::get('/miperfil', [AccountController::class, 'perfil']);
Route::post('/historialClinico', [AccountController::class, 'agregarHistorialPaciente']);
Route::put('/editHistorial', [AccountController::class, 'editarHistorialPaciente']);


// Rutas para generación de reportes 
Route::get('/reporteP/{x}', [ReporteController::class, 'reportePrueba']);
Route::get('/boleta/cita/{x}', [ReporteController::class, 'boletaCita'])->name('reporte.boleta');
Route::get('/reporte/medicamentos-uso', [ReporteController::class, 'reporteMedicamentosMasUsados']);
Route::get('/reporte/stock-medicamentos', [ReporteController::class, 'reporteStockAscendente']);
Route::get('/reporte-enfermedades-mes', [ReporteController::class, 'enfermedadesMesActualPDF']);
Route::get('/reporte-doctores', [ReporteController::class, 'reporteDoctores'])->name('reporte.doctores');
Route::get('/historial-enfermedades-paciente', [ReporteController::class, 'historialEnfermedades'])->name('reporte.doctores');


// Rutas para operaciones de Doctor protegidas con middleware auth
Route::middleware('auth')->group(function () {

    Route::post('/doctor/crear', [DoctorController::class, 'store'])->name('tecnico.panel');
    Route::get('/doctor/proximas-citas', [DoctorController::class, 'indexProxCita'])->name('tecnico.panel');
    Route::get('/doctor/anteriores-citas', [DoctorController::class, 'indexCitasAnteriores'])->name('doctor.consultasAnteriores');
    Route::get('/doctor/consulta/{x}', [DoctorController::class, 'vistaConsulta'])->name('doctor.consulta');
    Route::post('/doctor/guardar-consulta', [DoctorController::class, 'guardarConsulta'])->name('tecnico.panel');
    Route::put('/doctor/editar/{x}', [DoctorController::class, 'update'])->name('tecnico.panel');

    // Rutas para operaciones de Paciente
    Route::post('/paciente/crear', [PacienteController::class, 'store'])->name('tecnico.panel');
    Route::put('/paciente/editar/{x}', [PacienteController::class, 'update'])->name('tecnico.panel');
    
    // Rutas para técnicos
    Route::get('/tecnico/panel', [TecnicoController::class, 'index'])->name('tecnico.panel');

    Route::post('/tecnico/crear/tecnico/usuario', [TecnicoController::class, 'crearCuentaTecnico'])->name('tecnico.panel');
    Route::post('/tecnico/crear/rol', [TecnicoController::class, 'crearRol'])->name('tecnico.rol');
    Route::post('/tecnico/crear/permiso', [TecnicoController::class, 'crearPermiso'])->name('tecnico.rol');
    Route::post('/tecnico/asignar-permiso-rol', [TecnicoController::class, 'asinarPermisosRol'])->name('tecnico.rol');
    Route::post('/tecnico/asignar-permiso-user', [TecnicoController::class, 'asinarPermisosUser'])->name('tecnico.rol');
    Route::post('/tecnico/asignar-rol-user', [TecnicoController::class, 'asignarRolUser'])->name('tecnico.rol');
    Route::post('/tecnico/quitar-rol-user', [TecnicoController::class, 'quitarRolUser'])->name('tecnico.rol');
    Route::post('/tecnico/quitar-permiso-user', [TecnicoController::class, 'quitarPermisoUser'])->name('tecnico.rol');
    Route::post('/tecnico/quitar-permiso-rol', [TecnicoController::class, 'quitarPermisoRol'])->name('tecnico.rol');

    Route::get('/role/permisos/{x}', [TecnicoController::class, 'rolPermisosIndex'])->name('tecnico.panel');

    Route::post('/tecnico/crear-paciente/rol', [TecnicoController::class, 'crearPacienteForRol'])->name('tecnico.pacienterol');
    Route::post('/tecnico/crear-doctor/rol', [TecnicoController::class, 'crearDoctorForRol'])->name('tecnico.pacienterol');

    Route::post('/tecnico/crear/doctor/usuario', [TecnicoController::class, 'crearCuentaDoctor'])->name('tecnico.panel');
    Route::post('/tecnico/crear/paciente/usuario', [TecnicoController::class, 'crearCuentaPaciente'])->name('tecnico.panel');

    Route::get('/tecnico/verficarPaciente/{x}', [TecnicoController::class, 'verificarPaciente'])->name('tecnico.verificarPaciente');
    Route::get('/tecnico/verficarDoctor/{x}', [TecnicoController::class, 'verificarDoctor'])->name('tecnico.verificarDoc');

    Route::get('/tecnico/dashboard', [TecnicoController::class, 'dashboard'])->name('tecnico.dashboard');

    Route::get('/tecnico/usuario/{id}', [TecnicoController::class, 'registroDoctor'])->name('tecnico.panel');
    Route::get('/tecnico/panel/indexDoctor', [TecnicoController::class, 'indexDoctor'])->name('tecnico.doctorIndex');
    Route::get('/tecnico/panel/indexTecnico', [TecnicoController::class, 'indexTecnico'])->name('tecnico.doctorIndex');
    Route::get('/tecnico/panel/indexRoles', [TecnicoController::class, 'indexRoles'])->name('tecnico.rolesIndex');
    Route::get('/tecnico/panel/indexPermisos', [TecnicoController::class, 'indexPermisos'])->name('tecnico.permisoIndex');
    Route::get('/tecnico/panel/indexAsignaciones', [TecnicoController::class, 'indexAsignaciones'])->name('tecnico.asignacionesIndex');
    Route::get('/tecnico/panel/userAsignacion/{x}', [TecnicoController::class, 'indexAjusteCuenta'])->name('tecnico.userAsignacion');
    Route::get('/tecnico/panel/indexPaciente', [TecnicoController::class, 'indexPaciente'])->name('tecnico.doctorIndex');

    // Rutas para gestión de especialidades
    Route::post('/especialidades/crear', [EspecialidadController::class, 'store']);
    Route::put('/especialidades/editar/{id}', [EspecialidadController::class, 'update']);

    // Rutas para enfermedades
    Route::post('/enfermedad/crear', [EnfermedadController::class, 'store']);
    Route::put('/enfermedad/editar/{id}', [EnfermedadController::class, 'update']);

    // Rutas para medicamentos
    Route::post('/medicamento/crear', [MedicamentoController::class, 'store']);
    Route::put('/medicamento/editar/{x}', [MedicamentoController::class, 'update']);
    Route::put('/medicamento/{medicamento}', [MedicamentoController::class, 'update'])->name('medicamento.update');

    // Rutas para estados citas
    Route::get('/estadoCitas', [EstadoCitaController::class, 'index']);
    Route::post('/estadoCitas/crear', [EstadoCitaController::class, 'store']);
    Route::put('/estadoCitas/editar/{id}', [EstadoCitaController::class, 'update']);
});

// Rutas para mostrar listados con datos
Route::get('/sexo', function () {
    $sexos = Sexo::all();
    return view('SEXO.sexo', compact('sexos'));
})->name('sexo.index');

Route::get('/especialidad', function () {
    $especialidades = Especialidad::all();
    return view('especialidad.index', compact('especialidades'));
})->name('especialidades.index');

Route::get('/enfermedad', function () {
    $enfermedades = Enfermedad::all();
    return view('enfermedad.enfermedad', compact('enfermedades'));
})->name('enfermedad.index');

Route::get('/medicamento', function () {
    $medicamentos = Medicamentos::all(); 
    return view('medicamentos.medicamento', compact('medicamentos'));
})->name('medicamento.medicamento');


// Rutas para cambiar estado (activar/desactivar) especialidades, medicamentos y enfermedades
Route::put('/especialidades/estado/{id}', [EspecialidadController::class, 'cambiarEstado']);
Route::put('/medicamento/estado/{id}', [MedicamentoController::class, 'cambiarEstado']);
Route::put('/enfermedad/estado/{id}', [EnfermedadController::class, 'cambiarEstado'])->name('enfermedad.estado');


// Rutas para gestión de citas
Route::get('/citas/crear', [CitaController::class, 'index'])->name('citas.crear');
Route::put('/citas/cancelar', [CitaController::class, 'cancelarCita'])->name('citas.cancelar');
Route::post('/citas/guardar', [CitaController::class, 'guardar'])->name('citas.guardar');
Route::get('/mis-citas', [CitaController::class, 'misCitas'])->name('citas.misCitas');
Route::get('/mis-citas/{idPaciente}', [CitaController::class, 'misCitas'])->name('citas.misCitas');


// Ruta para que el paciente vea sus diagnósticos
Route::get('/paciente/diagnosticos', [PacienteController::class, 'historialPaciente'])->name('agendarCita.historialEnfermedades');


// Rutas para dashboard general (Laravel Breeze/Jetstream-like)
Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


// Grupo de rutas para configuración con middleware auth    
Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');
    Route::get('settings/profile', Profile::class)->name('settings.profile');
    Route::get('settings/password', Password::class)->name('settings.password');
    Route::get('settings/appearance', Appearance::class)->name('settings.appearance');
});

// Carga archivo de rutas de autenticación
require __DIR__.'/auth.php';

