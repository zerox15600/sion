<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Degree;
use App\Models\Group;
use App\Models\Employee;
use MoonShine\Laravel\Models\MoonshineUser;
use MoonShine\Laravel\Models\MoonshineUserRole;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Crear rol Admin
        $adminRole = MoonshineUserRole::firstOrCreate(
            ['name' => 'Administrador']
        );

        // 2. Crear usuario admin
        MoonshineUser::firstOrCreate(
            ['email' => 'admin@escuela.com'],
            [
                'name' => 'Administrador',
                'password' => Hash::make('password'),
                'moonshine_user_role_id' => $adminRole->id,
            ]
        );

        // 3. Crear grados
        $degrees = [
            ['name' => '11', 'level' => 11, 'is_active' => true],
            ['name' => '10', 'level' => 10, 'is_active' => true],
            ['name' => '9', 'level' => 9, 'is_active' => true],
        ];

        foreach ($degrees as $degree) {
            Degree::firstOrCreate(['name' => $degree['name']], $degree);
        }

        // 4. Crear grupos
        $degree11 = Degree::where('name', '11')->first();
        $degree10 = Degree::where('name', '10')->first();
        $degree9 = Degree::where('name', '9')->first();

        $groups = [
            ['degree_id' => $degree11->id, 'name' => '11-1', 'is_active' => true],
            ['degree_id' => $degree11->id, 'name' => '11-2', 'is_active' => true],
            ['degree_id' => $degree11->id, 'name' => '11-3', 'is_active' => true],
            ['degree_id' => $degree10->id, 'name' => '10-1', 'is_active' => true],
            ['degree_id' => $degree10->id, 'name' => '10-2', 'is_active' => true],
            ['degree_id' => $degree9->id, 'name' => '9-1', 'is_active' => true],
            ['degree_id' => $degree9->id, 'name' => '9-2', 'is_active' => true],
        ];

        foreach ($groups as $group) {
            Group::firstOrCreate(
                ['name' => $group['name']],
                $group
            );
        }

        // 5. Crear estudiantes de ejemplo
        $group11_1 = Group::where('name', '11-1')->first();
        
        $employees = [
            ['name' => 'Juan Pérez', 'degree_id' => $degree11->id, 'group_id' => $group11_1->id],
            ['name' => 'María García', 'degree_id' => $degree11->id, 'group_id' => $group11_1->id],
            ['name' => 'Pedro López', 'degree_id' => $degree11->id, 'group_id' => $group11_1->id],
        ];

        foreach ($employees as $employee) {
            Employee::firstOrCreate(
                ['name' => $employee['name']],
                $employee
            );
        }

        echo "✅ Datos creados exitosamente!\n";
        echo "📧 Admin: admin@escuela.com\n";
        echo "🔑 Password: password\n";
    }
}