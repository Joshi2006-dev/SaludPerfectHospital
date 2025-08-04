<?php

namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use App\Models\Paciente;


class VerificarPaciente
{
    public function handle($request, Closure $next)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        $existePaciente = Paciente::where('idPaciente', $user->dni)->exists();

        if (!$existePaciente) {
            return redirect()->route('paciente.form') 
                ->with('warning', 'Debes completar tu información de paciente antes de continuar.');
        }

        return $next($request);
    }

}
