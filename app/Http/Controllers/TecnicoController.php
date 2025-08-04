<?php

namespace App\Http\Controllers;
use App\Models\Doctor;
use App\Models\Paciente;
use App\Models\Sexo;
use App\Models\Especialidad;
use App\Models\Enfermedad;
use App\Models\enfermedades_consulta;
use App\Models\User;
use App\Models\Cita;
use App\Models\Medicamentos;
use Illuminate\Support\Facades\DB;
use App\Livewire\Auth\Register;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Carbon\Carbon;

use Illuminate\Http\Request;


/**
 * Controlador encargado de gestionar funcionalidades reservadas al rol 'Tecnico'.
 * 
 * Maneja permisos, roles, asignaciones de usuarios, verificación y creación de cuentas,
 * así como la visualización de reportes y estadísticas del sistema.
 */
class TecnicoController extends Controller  
{  /**
     * Muestra el panel principal para usuarios con rol 'Tecnico'.
     *
     */
    public function index()
    {
        $user = auth()->user();

        if (!$user || !$user->hasRole('Tecnico')) {
            abort(403, 'Acceso no autorizado');
        }

        return view('tecnico.panel');
    }
/**
     * Muestra el listado de todos los permisos disponibles en el sistema.
     *
     */
    public function indexPermisos(){
        $user = auth()->user();
        if (!$user || !$user->hasRole('Tecnico')) {
            abort(403, 'Acceso no autorizado');
        }
        $permisos=Permission::all();
        return view('tecnico.permisoIndex')->with('permisos',$permisos);
    }


      /**
     * Crea un nuevo permiso basado en la solicitud recibida.
     *
     */
    public function crearPermiso(Request $request){
        $request->validate([
        'permisoC' => 'required|string|max:255|unique:permissions,name',
        ]);
        $permiso = Permission::create(['name'=>$request->get('permisoC')]);
        if(($permiso && $permiso->id>0)){
            return redirect('/tecnico/panel/indexPermisos')->with('success', 'Se creo correctamento el permiso'); 
        }else{
            return redirect('/tecnico/panel/indexPermisos')->with('error', 'El permiso no pudo ser creado'); 
        }
    }
  /**
     * Muestra el listado de roles existentes.
     *
     */
    public function indexRoles(){
        $user = auth()->user();
        if (!$user || !$user->hasRole('Tecnico')) {
            abort(403, 'Acceso no autorizado');
        }
        $roles=Role::all();
        return view('tecnico.rolesIndex')->with('roles',$roles);
    }

    
    /**
     * Muestra la página para ajustar roles y permisos de un usuario específico.
     *
     */
    public function indexAjusteCuenta(string $id){
        $user = auth()->user();
        if (!$user || !$user->hasRole('Tecnico')) {
            abort(403, 'Acceso no autorizado');
        }
        $user=User::find($id);
        $rolesAll=Role::all();
        $permisos=Permission::all();
        $roles=$user->roles;
        $rolesNo=$rolesAll->diff($roles);
        $permisosDirectos = $user->permissions;
        $permisosPorRoles = $user->roles
        ->map(function ($rol) {
            return $rol->permissions;
        })
        ->flatten()
        ->unique('id');
        $permisosUser = $user->getAllPermissions();
        $noPermisos=$permisos->diff($permisosUser);
        return view('tecnico.usuarioAsignacion')
        ->with('roles',$roles)
        ->with('user',$user)
        ->with('pDirectos',$permisosDirectos)
        ->with('pRol',$permisosPorRoles)
        ->with('permisos',$permisosUser)
        ->with('otrosPermisos', $noPermisos)
        ->with('rolesNo',$rolesNo);
    }
 /**
     * Muestra la vista para verificar datos de un paciente.
     *
     */
    public function verificarPaciente(string $id){
        $user=User::find($id);
        $sexo=Sexo::all();  
        return view('auth.verificarPaciente')
        ->with('user',$user)
        ->with('sexo',$sexo);
    }
  /**
     * Muestra la vista para verificar datos de un doctor.
     *
     */
    public function verificarDoctor(string $id){
        $user=User::find($id);
        $sexo=Sexo::all();  
        $especialidad=Especialidad::all();
        return view('auth.verificarDoctor')
        ->with('user',$user)
        ->with('sexo',$sexo)
        ->with('especialidades',$especialidad);
    }
/**
     * Crea un registro de doctor y asigna el rol correspondiente al usuario.
     *
     */
    public function crearDoctorForRol(Request $request){
        $user=User::find($request->get('idUsuario'));
        $rol=Role::find(3);
        $doctor=new Doctor();
        $doctor->idDoctor=$request->get('dni');
        $doctor->idSexo=$request->get('sexo');
        $doctor->idEspecialidad=$request->get('especialidad');
        $doctor->nombreDoctor=strtoupper($request->get('primer_nombre'));
        $doctor->apellidoDoctor=strtoupper($request->get('primer_apellido'));
        $doctor->fechaNacimiento=$request->get('fecha_nacimiento');
        $doctor->telefono=$request->get('telefono');
        $doctor->direccion=strtoupper($request->get('direccion'));
        $doctor->save();
        if($doctor){
            $user->assignRole($rol);
            return redirect()->route('tecnico.userAsignacion',['x'=>$user->id])
            ->with('success','Rol asigando correctamente.');
        }        
    }
    /**
     * Crea un registro de paciente y asigna el rol correspondiente al usuario.
     *
  */
    public function crearPacienteForRol(Request $request){
        $user=User::find($request->get('idUsuario'));
        $rol=Role::find(2);
        $paciente=new Paciente();
        $paciente->idPaciente=$request->get('dni');
        $paciente->idSexo=$request->get('sexo');
        $paciente->nombrePaciente=strtoupper($request->get('primer_nombre'));
        $paciente->apellidoPaciente=strtoupper($request->get('primer_apellido'));
        $paciente->fechaNacimiento=$request->get('fecha_nacimiento');
        $paciente->telefono=$request->get('telefono');
        $paciente->direccion=strtoupper($request->get('direccion'));
        $paciente->save();
        if($paciente){
            $user->assignRole($rol);
            return redirect()->route('tecnico.userAsignacion',['x'=>$user->id])
            ->with('success','Rol asigando correctamente.');
        }        
    }
 /**
     * Asigna un rol a un usuario, verificando que existan los datos necesarios en otras tablas.
     *
    */
    public function asignarRolUser(Request $request){
        $user=User::find($request->get('idUserR'));
        $rol=Role::find($request->get('idRolR'));
        if($rol->id==2){
            $existPaciente=Paciente::where('idPaciente',$user->dni)->exists();
            if(!$existPaciente){
                return redirect()->route('tecnico.verificarPaciente',['x'=>$user->id]);
            }
        }elseif($rol->id==3){
            $existeDoctor=Doctor::where('idDoctor',$user->dni)->exists();
            if(!$existeDoctor){
                return redirect()->route('tecnico.verificarDoc',['x'=>$user->id]);
            }
        }
        $user->assignRole($rol);
        return back()->with('success','Rol asigando correctamente.');
    }
   /**
     * Remueve un rol asignado a un usuario.
     *
     */
    public function quitarRolUser(Request $request){
        $user=User::find($request->get('idUserQ'));
        $rol=Role::find($request->get('idRolQ'));
        $user->removeRole($rol);
        return back()->with('success','Se ha removido el rol');

    }
   /**
     * Asigna un permiso directo a un usuario.
     *
     */
    public function asinarPermisosUser(Request $request){
        $user=User::findOrFail($request->get('idUserC'));
        $permiso=Permission::findOrFail($request->get('idPermisoC'));
        $user->givePermissionTo($permiso);
        return back()->with('success','Permiso asigando correctamente.');
    }
  /**
     * Revoca un permiso directo a un usuario.
     *
     */
    public function quitarPermisoUser(Request $request){
        $user=User::findOrFail($request->get('idUserQ'));
        $permiso=Permission::findOrFail($request->get('idPermisoQ'));
        $user->revokePermissionTo($permiso);
        return back()->with('success','Se ha quitado el permiso');
    }
  /**
     * Lista todos los usuarios con sus roles para la administración de asignaciones.
     *
     */
    public function indexAsignaciones(){
        $user = auth()->user();
        if (!$user || !$user->hasRole('Tecnico')) {
            abort(403, 'Acceso no autorizado');
        }
        $usuarios=User::with('roles')->get();
        return view('tecnico.asignacionesIndex')->with('usuarios',$usuarios);
    }
   /**
     * Crea un nuevo rol en el sistema.
     *
     */
    public function crearRol(Request $request){
        $request->validate([
        'rolC' => 'required|string|max:255|unique:roles,name',
        ]);
        $rol = Role::create(['name'=>$request->get('rolC')]);
        if(($rol && $rol->id>0)){
            return redirect('/tecnico/panel/indexRoles')->with('success', 'Se creo correctamento el rol'); 
        }else{
            return redirect('/tecnico/panel/indexRoles')->with('error', 'El rol no pudo ser creado'); 
        }
    }
    /**
     * Muestra los permisos asignados y disponibles para un rol específico.
     *
     */
    public function rolPermisosIndex(string $id){
        $user = auth()->user();
        if (!$user || !$user->hasRole('Tecnico')) {
            abort(403, 'Acceso no autorizado');
        }

        $rol=Role::findOrFail($id);
        $permisos=Permission::All();
        $noRolPermisos=$permisos->diff($rol->permissions);
        $rolPermisos=$rol->permissions;
        return view('tecnico.rolPermisos')
        ->with('roles',$rol)
        ->with('permisos',$rolPermisos)
        ->with('otrosPermisos', $noRolPermisos);
    }
        /**
     * Asigna un permiso a un rol.
     *
     */

    public function asinarPermisosRol(Request $request){
        $rol=Role::findOrFail($request->get('idrolC'));
        $permiso=Permission::findOrFail($request->get('idPermisoC'));
        $rol->givePermissionTo($permiso);
        return back()->with('success','Permiso asigando correctamente.');
    }

    /**
     * Revoca un permiso de un rol.
     *
     */
    public function quitarPermisoRol(Request $request){
        $rol=Role::findOrFail($request->get('idrolQ'));
        $permiso=Permission::findOrFail($request->get('idPermisoQ'));
        $rol->revokePermissionTo($permiso);
        return back()->with('success','Se ha quitado el permiso');
    }
    /**
     * Muestra la lista de doctores con y sin cuentas de usuario en el sistema,
     * además de los datos necesarios para crear o verificar registros.
     *
     */
    public function indexDoctor(){
        $user = auth()->user();
        if (!$user || !$user->hasRole('Tecnico')) {
            abort(403, 'Acceso no autorizado');
        }
        $role='Doctor';
        $sexo=Sexo::all();
        $especialidad=Especialidad::all();
        $dnisUsuarios = User::pluck('dni')->toArray();
        $doctorSinCuenta = Doctor::whereNotIn('idDoctor', $dnisUsuarios)->get();
        $doctorConCuenta = Doctor::whereIn('idDoctor', $dnisUsuarios)->get();
        return view('tecnico.doctorIndex')->with('docWithout',$doctorSinCuenta)->with('docWith',$doctorConCuenta)->with('espe',$especialidad)->with('sex',$sexo)->with('rol',$role);
    }
        /**
     * Muestra la lista de pacientes con y sin cuentas de usuario en el sistema,
     * además de los datos necesarios para crear o verificar registros.
     *
     */

    public function indexPaciente(){
        $user = auth()->user();
        if (!$user || !$user->hasRole('Tecnico')) {
            abort(403, 'Acceso no autorizado');
        }
        $sexo=Sexo::all();
        $dnisUsuarios = User::pluck('dni')->toArray();
        $PaciSinCuenta = Paciente::whereNotIn('idPaciente', $dnisUsuarios)->get();
        $PaciConCuenta = Paciente::whereIn('idPaciente', $dnisUsuarios)->get();
        return view('tecnico.pacienteIndex')->with('PacWithout',$PaciSinCuenta)->with('PacWith',$PaciConCuenta)->with('sex',$sexo);
    }
    /**
     * Muestra la lista de usuarios con rol 'Tecnico'.
     *
     */
    public function indexTecnico(){
        $user = auth()->user();
        if (!$user || !$user->hasRole('Tecnico')) {
            abort(403, 'Acceso no autorizado');
        }
        $usuariosTec = User::role('Tecnico')->get();
        return view('tecnico.tecnicoIndex')->with('Tecnicos',$usuariosTec);
    
    }

  /**
     * Muestra la página de registro de un doctor específico.
     *
     */
    public function registroDoctor(string $id)
    {
        $doctor=Doctor::where('idDoctor',$id)->first();
        $role='Doctor';
        return view('tecnico.registro')->with('datoD',$doctor)->with('rol',$role);
    }

 /**
     * Crea una cuenta de usuario para un doctor y asigna el rol 'Doctor'.
     *
     */
    public function crearCuentaDoctor(Request $request){
        $request->validate([
        'dniR' => 'required|string|max:13|unique:users,dni',
        'nombreR' => 'required|string|max:255',
        'correoR' => 'required|string|email|max:255|unique:users,email',
        'contrasenaR' => 'required|string|min:8',
        ]);

        $user = User::create([
            'dni' => $request->dniR,
            'name' => $request->nombreR,
            'email' => $request->correoR,
            'password' => Hash::make($request->contrasenaR),
        ]);

        if ($user) {
            $user->assignRole('Doctor');
        }

        return redirect()->back()->with('success', 'Cuenta de doctor creada correctamente'); 
    }

     /**
     * Crea una cuenta de usuario para un paciente y asigna el rol 'Paciente'.
     *
     */
    public function crearCuentaPaciente(Request $request){
        $request->validate([
        'dniR' => 'required|string|max:13|unique:users,dni',
        'nombreR' => 'required|string|max:255',
        'correoR' => 'required|string|email|max:255|unique:users,email',
        'contrasenaR' => 'required|string|min:8',
        ]);

        $user = User::create([
            'dni' => $request->dniR,
            'name' => $request->nombreR,
            'email' => $request->correoR,
            'password' => Hash::make($request->contrasenaR),
        ]);

        if ($user) {
            $user->assignRole('Paciente');
        }
        return redirect()->back()->with('success', 'Cuenta de paciente creada correctamente'); 
    }

    
    /**
     * Crea una cuenta de usuario para un técnico y asigna el rol 'Tecnico'.
     *
     */
    public function crearCuentaTecnico(Request $request)
    {
        $request->validate([
            'dniR' => 'required|string|max:13|unique:users,dni',
            'nombreR' => 'required|string|max:255',
            'correoR' => 'required|string|email|max:255|unique:users,email',
            'contrasenaR' => 'required|string|min:8',
        ]);

        try {
            $user = User::create([
                'dni' => $request->dniR,
                'name' => $request->nombreR,
                'email' => $request->correoR,
                'password' => Hash::make($request->contrasenaR),
            ]);

            if (!$user) {
                return redirect()->back()->with('error', 'No se pudo crear la cuenta del técnico.');
            }

            $user->assignRole('Tecnico');

            return redirect()->back()->with('success', 'Cuenta de técnico creada correctamente.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Ocurrió un error al crear la cuenta: ' . $e->getMessage());
        }
    }

      /**
     * Genera datos estadísticos para el dashboard del técnico, incluyendo conteos de roles,
     * citas según estado y medicamentos con stock bajo.
     *
     */
    public function dashboard(){
        $user = auth()->user();

        if (!$user || !$user->hasRole('Tecnico')) {
            abort(403, 'Acceso no autorizado');
        }
        $hoy = Carbon::today();
        $tecnicos=User::role('Tecnico')->count();
        $pacientes=User::role('Paciente')->count();
        $doctores=User::role('Doctor')->count();
        
        $citasPendientes= Cita::whereDate('fechaCita',$hoy)
        ->where('idEstado',1)
        ->count();
        $citasAtendidas= Cita::whereDate('fechaCita',$hoy)
        ->where('idEstado',2)
        ->count();
        $citasCanceladas= Cita::whereDate('fechaCita',$hoy)
        ->where('idEstado',3)
        ->count();
        
        $medicamentosBajos = Medicamentos::orderBy('stock','asc')
        ->take(3)
        ->get();

        $enfermedadesMasDiag = DB::table('enfermedades_consultas')
        ->join('enfermedads', 'enfermedades_consultas.idEnfermedad', '=', 'enfermedads.id')
        ->select('enfermedads.enfermad', DB::raw('COUNT(*) as total'))
        ->groupBy('enfermedads.enfermad')
        ->orderByDesc('total')
        ->limit(5)
        ->get();

        return view('dashboardR')
        ->with('enfermedades',$enfermedadesMasDiag)
        ->with('tecnicos',$tecnicos)
        ->with('pacientes',$pacientes)
        ->with('doctores',$doctores)
        ->with('pendientes',$citasPendientes)
        ->with('atendidas',$citasAtendidas)
        ->with('canceladas',$citasCanceladas)
        ->with('medicamentos',$medicamentosBajos);
    }

}
