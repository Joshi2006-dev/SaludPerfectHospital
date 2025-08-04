<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\Sexo;
use App\Models\Estado_Cita;
use Spatie\Permission\Models\Permission;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        Sexo::create(['sexo'=>'MASCULINO']);
        Sexo::create(['sexo'=>'FEMENINO']);
        Estado_Cita::create(['estado'=>'PENDIENTE']);
        Estado_Cita::create(['estado'=>'ATENDIDA']);
        Estado_Cita::create(['estado'=>'CANCELADA']);
        Estado_Cita::create(['estado'=>'PERDIDA']);
        $roleAdmin = Role::create(['name' => 'Tecnico']);
        $roleUser = Role::create(['name' => 'Paciente']);
        $roleDoctor = Role::create(['name' => 'Doctor']);

        Permission::create(['name' => 'registrar pacientes']);
        Permission::create(['name' => 'registrar doctores']);
        Permission::create(['name' => 'registrar tecnicos']);
        Permission::create(['name' => 'registrar enfermedades']);
        Permission::create(['name' => 'registrar medicamentos']);
        Permission::create(['name' => 'registrar especialidades']);
        Permission::create(['name' => 'registrar sexo']);
        Permission::create(['name' => 'agendar citas']);
        Permission::create(['name' => 'buscar enfermedades']);
        Permission::create(['name' => 'registrar historial clinico']);
        Permission::create(['name' => 'buscar medicamentos']);
        Permission::create(['name' => 'atender citas']);
        Permission::create(['name' => 'realizar consultas']);
        

        $adminUser=User::query()->create(['dni'=>'0000111122222','name'=>'Admin','email'=>'admin@local.com','password'=>'12345','email_verified_at'=>now()]);


        $adminUser->assignRole($roleAdmin);

        $controlTotal=Permission::query()->pluck('name');

        $roleAdmin->syncPermissions(['registrar pacientes','registrar doctores','registrar tecnicos','registrar medicamentos','registrar enfermedades','registrar especialidades','registrar sexo']);
    }
}
