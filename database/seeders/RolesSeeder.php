<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use MoonShine\Laravel\Models\MoonshineUser;
use MoonShine\Laravel\Models\MoonshineUserRole;
use Illuminate\Support\Facades\Hash;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        // ===========================
        // CREAR ROLES
        // ===========================
        
        $admin = MoonshineUserRole::firstOrCreate(['name' => 'Administrador']);
        $coordinador = MoonshineUserRole::firstOrCreate(['name' => 'Coordinador']);
        $profesor = MoonshineUserRole::firstOrCreate(['name' => 'Profesor']);
        $consultor = MoonshineUserRole::firstOrCreate(['name' => 'Consultor']);

        // ===========================
        // CREAR USUARIOS DE PRUEBA
        // ===========================
        
        MoonshineUser::firstOrCreate(
            ['email' => 'admin@escuela.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('password'),
                'moonshine_user_role_id' => $admin->id,
            ]
        );

        MoonshineUser::firstOrCreate(
            ['email' => 'coordinador@escuela.com'],
            [
                'name' => 'Coordinador',
                'password' => Hash::make('password'),
                'moonshine_user_role_id' => $coordinador->id,
            ]
        );

        MoonshineUser::firstOrCreate(
            ['email' => 'profesor@escuela.com'],
            [
                'name' => 'Profesor',
                'password' => Hash::make('password'),
                'moonshine_user_role_id' => $profesor->id,
            ]
        );

        MoonshineUser::firstOrCreate(
            ['email' => 'consultor@escuela.com'],
            [
                'name' => 'Consultor',
                'password' => Hash::make('password'),
                'moonshine_user_role_id' => $consultor->id,
            ]
        );

        echo "✅ Roles y usuarios creados!\n";
        echo "📧 admin@escuela.com / password\n";
        echo "📧 coordinador@escuela.com / password\n";
        echo "📧 profesor@escuela.com / password\n";
        echo "📧 consultor@escuela.com / password\n";
    }
}