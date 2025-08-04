<?php

namespace App\Livewire\Tecnico;

use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Facades\Hash;

class RegistrarUsuario extends Component
{
    public string $dni = '';
    public string $name = '';
    public string $email = '';
    public string $password = '';

    public function guardarUsuario()
    {
        $this->validate([
            'dni' => 'required|unique:users,dni',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
        ]);

        User::create([
            'dni' => $this->dni,
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
        ]);

        session()->flash('success', 'Usuario creado correctamente.');
        $this->reset(); 
    }

    public function render()
    {
        return view('livewire.tecnico.registrar-usuario');
    }
}
