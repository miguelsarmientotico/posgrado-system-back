<?php

namespace Database\Seeders;

use App\Models\Unit;
use App\Models\User;
use App\Models\UserUnit;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $unit = Unit::create([
            'name' => 'Unidad de Posgrado de la Facultad de Produccion y Servicios'
        ]);
        $superadminRole = Role::firstOrCreate(['name' => 'Superadmin']);
        $EscuelaAdminRole = Role::firstOrCreate(['name' => 'EscuelaAdmin']);
        $EscuelaUserRole = Role::firstOrCreate(['name' => 'EscuelaUser']);
        $UnidadAdminRole = Role::firstOrCreate(['name' => 'UnidadAdmin']);
        $UnidadUserRole = Role::firstOrCreate(['name' => 'UnidadUser']);
        $DocenteRole = Role::firstOrCreate(['name' => 'Docente']);
        $AlumnoRole = Role::firstOrCreate(['name' => 'Alumno']);
        $Invitado = Role::firstOrCreate(['name' => 'Invitado']);
        $superadminAdmin = User::factory()->create([
            'name' => 'Miguel Sarmiento',
            'email' => 'sarmientomiguel3@gmail.com',
        ]);
        $superadminAdmin->assignRole('Superadmin');
        $superadmin = User::factory()->create([
            'name' => 'superadmin',
            'email' => 'superadmin@gmail.com',
        ]);
        $superadmin->assignRole('Superadmin');
        $escuelaadmin = User::factory()->create([
            'name' => 'escuelaadmin',
            'email' => 'escuelaadmin@gmail.com',
        ]);
        $escuelaadmin->assignRole('EscuelaAdmin');
        $escuelauser = User::factory()->create([
            'name' => 'escuelauser',
            'email' => 'escuelauser@gmail.com',
        ]);
        $escuelauser->assignRole('EscuelaUser');
        $unidadadmin = User::factory()->create([
            'name' => 'unidadadmin',
            'email' => 'unidadadmin@gmail.com',
        ]);
        $unidadadmin->assignRole('UnidadAdmin');
        $unidaduser = User::factory()->create([
            'name' => 'unidaduser',
            'email' => 'unidaduser@gmail.com',
        ]);
        $unidaduser->assignRole('UnidadUser');

        UserUnit::create([
            'user_id' => $unidaduser->id,
            'unit_id' => $unit->id,
        ]);

        UserUnit::create([
            'user_id' => $unidadadmin->id,
            'unit_id' => $unit->id,
        ]);

        $docente = User::factory()->create([
            'name' => 'docente',
            'email' => 'docente@gmail.com',
        ]);
        $docente->assignRole('Docente');
        $alumno = User::factory()->create([
            'name' => 'alumno',
            'email' => 'alumno@gmail.com',
        ]);
        $alumno->assignRole('Alumno');
        $invitado = User::factory()->create([
            'name' => 'invitado',
            'email' => 'invitado@gmail.com',
        ]);
        $invitado->assignRole('Invitado');
    }
}
