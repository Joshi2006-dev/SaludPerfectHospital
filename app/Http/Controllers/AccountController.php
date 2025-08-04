<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Doctor;
use App\Models\Paciente;
use App\Models\Sexo;
use App\Models\historialPaciente;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

/**
 * Controlador para gestión de cuentas de usuario,
 * incluyendo registro, login, perfil y actualización de contraseña.
 */
class AccountController extends Controller
{
     /**
     * Verifica si un DNI o correo ya existe en la base de datos.
     *
     */
    public function verificarDniCorreo(Request $request)
    {
        $dniExiste = User::where('dni', $request->dni)->exists();
        $correoExiste = User::where('email', $request->correo)->exists();

        return response()->json([
            'dniExiste' => $dniExiste,
            'correoExiste' => $correoExiste,
        ]);
    }
    /**
     * Muestra el perfil del usuario autenticado, con datos específicos
     * según su rol (Doctor, Paciente o usuario genérico).
     *
     */
    public function perfil(){
        $user = auth()->user();
        $historial=historialPaciente::where('idPaciente',$user->dni)->first();
        if ($user->hasRole('Doctor') && $user->doctor) {
            $datos = $user->doctor;
        } elseif ($user->hasRole('Paciente') && $user->paciente) {
            $datos = $user->paciente;
        } else {
            $datos = $user;
        }
        return view('perfil.perfil',compact('user', 'datos','historial'));
    }

    public function agregarHistorialPaciente(Request $request){
        $user=auth()->user();
        $historial=new historialPaciente();
        $historial->idPaciente=$user->dni;
        $historial->alergias=$request->get('alergiaR');
        $historial->enfermedadesBase=$request->get('enferBaseR');
        $historial->save();
        return redirect()->back();
    }

    public function editarHistorialPaciente(Request $request){
        $historial=historialPaciente::where('idPaciente',$request->get('dniE'))->first();
        $historial->alergias=$request->get('alergiaE');
        $historial->enfermedadesBase=$request->get('enferBaseE');
        $historial->save();
        return redirect($request);
    }

    /**
     * Actualiza la contraseña del usuario autenticado.
     * Verifica la contraseña actual y que la nueva contraseña coincida con la confirmación.
     *
     */

    public function actualizarClave(Request $request)
    {
        $user = auth()->user();

        if (!Hash::check($request->actual, $user->password)) {
            return back()->with([
                'error' => 'La contraseña actual no es correcta.',
                'abrirPassword' => true
            ]);
        }

        if ($request->nueva !== $request->confirmar) {
            return back()->with([
                'error' => 'Las nuevas contraseñas no coinciden.',
                'abrirPassword' => true
            ]);
        }

        
        $user->password = Hash::make($request->nueva);
        $user->save();

        return redirect('/miperfil')->with([
            'success' => 'Contraseña actualizada correctamente.',
            'abrirPassword' => true
        ]);
    }
    /**
     * Muestra el formulario de login.
     *
     */
   public function showLogin()
    {
        return view('auth.login');
    }
    /**
     * Procesa el inicio de sesión del usuario.
     * Valida las credenciales y genera sesión.
     *
     */
    public function processLogin(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials, $request->has('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended('/protected');
        }

        return back()->withErrors([
            'email' => 'Las credenciales no coinciden con nuestros registros.',
        ])->withInput();
    }

    /**
     * Redirige a la ruta protegida tras login exitoso.
     *
     */
    public function protected()
    {
        return redirect('/casa');
    }


    /**
     * Muestra el formulario de registro.
     *
     */
    public function showRegister()
    {
        $sexos = Sexo::all(); 
        return view('auth.register', compact('sexos')); 
    }

   /**
     * Procesa el registro de un nuevo paciente.
     * Crea el paciente, el usuario y asigna el rol 'Paciente'.
     *
     */
    public function processRegister(Request $request)
    {
        $request->validate([
            'dni' => 'required|string|max:13|unique:pacientes,idPaciente',
            'nombre' => 'required|string|max:50',
            'apellido' => 'required|string|max:50',
            'sexo_id' => 'required|integer',
            'fecha_nacimiento' => 'required|date',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'email' =>'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
        ]);

            $paciente = new Paciente();
            $paciente->idPaciente = $request->dni;
            $paciente->idSexo = $request->sexo_id;
            $paciente->nombrePaciente = strtoupper($request->nombre);
            $paciente->apellidoPaciente = strtoupper($request->apellido);
            $paciente->fechaNacimiento = $request->fecha_nacimiento;
            $paciente->telefono = strtoupper($request->telefono);
            $paciente->direccion = strtoupper($request->direccion);
            $paciente->save();

            if($paciente){

                $user= User::create([
                    'dni'=>$request->dni,
                    'name'=>$request->nombre.' '.$request->apellido,
                    'email'=>$request->email,
                    'password' => Hash::make($request->password),
                ]);

                if($user){
                    $user->assignRole('Paciente');
                    Auth::login($user);
                    return redirect('/');
                }
            }
    }
}

