<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use MoonShine\Laravel\Models\MoonshineUser;
use MoonShine\Laravel\Models\MoonshineUserRole;
use Illuminate\Support\Facades\Hash;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // ===========================
        // 1. CREAR ROLES
        // ===========================
        
        $admin = MoonshineUserRole::firstOrCreate(
            ['name' => 'Administrador'],
            ['guard_name' => 'moonshine', 'is_active' => true]
        );

        $coordinador = MoonshineUserRole::firstOrCreate(
            ['name' => 'Coordinador'],
            ['guard_name' => 'moonshine', 'is_active' => true]
        );

        $profesor = MoonshineUserRole::firstOrCreate(
            ['name' => 'Profesor'],
            ['guard_name' => 'moonshine', 'is_active' => true]
        );

        $consultor = MoonshineUserRole::firstOrCreate(
            ['name' => 'Consultor'],
            ['guard_name' => 'moonshine', 'is_active' => true]
        );

        // ===========================
        // 2. CREAR USUARIOS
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

        echo "✅ Roles y usuarios creados exitosamente!\n";
    }
}