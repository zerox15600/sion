<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use MoonShine\Laravel\Models\MoonshineUserRole;

class PermissionsSeeder extends Seeder
{
    public function run(): void
    {
        $admin = MoonshineUserRole::where('name', 'Administrador')->first();
        $coordinador = MoonshineUserRole::where('name', 'Coordinador')->first();
        $profesor = MoonshineUserRole::where('name', 'Profesor')->first();
        $consultor = MoonshineUserRole::where('name', 'Consultor')->first();

        // ===========================
        // ADMINISTRADOR - Todos los permisos
        // ===========================
        $admin->permissions()->createMany([
            ['name' => 'degrees.view', 'guard_name' => 'moonshine'],
            ['name' => 'degrees.create', 'guard_name' => 'moonshine'],
            ['name' => 'degrees.edit', 'guard_name' => 'moonshine'],
            ['name' => 'degrees.delete', 'guard_name' => 'moonshine'],
            ['name' => 'groups.view', 'guard_name' => 'moonshine'],
            ['name' => 'groups.create', 'guard_name' => 'moonshine'],
            ['name' => 'groups.edit', 'guard_name' => 'moonshine'],
            ['name' => 'groups.delete', 'guard_name' => 'moonshine'],
            ['name' => 'employees.view', 'guard_name' => 'moonshine'],
            ['name' => 'employees.create', 'guard_name' => 'moonshine'],
            ['name' => 'employees.edit', 'guard_name' => 'moonshine'],
            ['name' => 'employees.delete', 'guard_name' => 'moonshine'],
            ['name' => 'attendance.view', 'guard_name' => 'moonshine'],
            ['name' => 'attendance.create', 'guard_name' => 'moonshine'],
            ['name' => 'attendance.edit', 'guard_name' => 'moonshine'],
            ['name' => 'attendance.delete', 'guard_name' => 'moonshine'],
            ['name' => 'social_services.view', 'guard_name' => 'moonshine'],
            ['name' => 'social_services.create', 'guard_name' => 'moonshine'],
            ['name' => 'social_services.edit', 'guard_name' => 'moonshine'],
            ['name' => 'social_services.delete', 'guard_name' => 'moonshine'],
            ['name' => 'services.view', 'guard_name' => 'moonshine'],
            ['name' => 'services.create', 'guard_name' => 'moonshine'],
            ['name' => 'services.edit', 'guard_name' => 'moonshine'],
            ['name' => 'services.delete', 'guard_name' => 'moonshine'],
        ]);

        // ===========================
        // COORDINADOR - Ver casi todo, editar la mayoría
        // ===========================
        $coordinador->permissions()->createMany([
            ['name' => 'degrees.view', 'guard_name' => 'moonshine'],
            ['name' => 'groups.view', 'guard_name' => 'moonshine'],
            ['name' => 'groups.create', 'guard_name' => 'moonshine'],
            ['name' => 'groups.edit', 'guard_name' => 'moonshine'],
            ['name' => 'employees.view', 'guard_name' => 'moonshine'],
            ['name' => 'employees.create', 'guard_name' => 'moonshine'],
            ['name' => 'employees.edit', 'guard_name' => 'moonshine'],
            ['name' => 'attendance.view', 'guard_name' => 'moonshine'],
            ['name' => 'attendance.create', 'guard_name' => 'moonshine'],
            ['name' => 'attendance.edit', 'guard_name' => 'moonshine'],
            ['name' => 'social_services.view', 'guard_name' => 'moonshine'],
            ['name' => 'social_services.edit', 'guard_name' => 'moonshine'],
            ['name' => 'services.view', 'guard_name' => 'moonshine'],
        ]);

        // ===========================
        // PROFESOR - Solo asistencia y ver estudiantes
        // ===========================
        $profesor->permissions()->createMany([
            ['name' => 'degrees.view', 'guard_name' => 'moonshine'],
            ['name' => 'groups.view', 'guard_name' => 'moonshine'],
            ['name' => 'employees.view', 'guard_name' => 'moonshine'],
            ['name' => 'attendance.view', 'guard_name' => 'moonshine'],
            ['name' => 'attendance.create', 'guard_name' => 'moonshine'],
            ['name' => 'attendance.edit', 'guard_name' => 'moonshine'],
            ['name' => 'social_services.view', 'guard_name' => 'moonshine'],
        ]);

        // ===========================
        // CONSULTOR - Solo ver
        // ===========================
        $consultor->permissions()->createMany([
            ['name' => 'degrees.view', 'guard_name' => 'moonshine'],
            ['name' => 'groups.view', 'guard_name' => 'moonshine'],
            ['name' => 'employees.view', 'guard_name' => 'moonshine'],
            ['name' => 'attendance.view', 'guard_name' => 'moonshine'],
            ['name' => 'social_services.view', 'guard_name' => 'moonshine'],
            ['name' => 'services.view', 'guard_name' => 'moonshine'],
        ]);

        echo "✅ Permisos asignados exitosamente!\n";
    }
}