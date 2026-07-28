<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\LunchAttendance\Pages;

use App\Models\Employee;
use App\Models\Grade;
use App\MoonShine\Resources\LunchAttendance\LunchAttendanceResource;
use App\MoonShine\Resources\Grade\GradeResource;
use App\MoonShine\Resources\Employee\EmployeeResource;
use MoonShine\Laravel\Pages\Crud\FormPage;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Date;
use MoonShine\UI\Fields\Checkbox;
use MoonShine\UI\Fields\Text;
use MoonShine\UI\Fields\Select;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\Contracts\UI\FormBuilderContract;
use MoonShine\UI\Components\FormBuilder;
use MoonShine\Contracts\UI\FieldContract;
use MoonShine\Contracts\Core\TypeCasts\DataWrapperContract;
use MoonShine\Support\ListOf;
use Throwable;

class LunchAttendanceFormPage extends FormPage
{
    protected function fields(): iterable
    {
        // Obtener valores anteriores
        $gradeId = old('grade_id', request()->input('grade_id'));
        $employeeId = old('employee_id', request()->input('employee_id'));
        $date = old('date', now()->format('Y-m-d'));
        $attended = old('attended', false);
        $notes = old('notes', '');
        
        // Grados disponibles
        $grades = Grade::orderBy('grade')
            ->pluck('grade', 'id')
            ->toArray();
        
        // Empleados filtrados por grado
        $employees = ['' => 'Seleccione un grado primero'];
        if ($gradeId) {
            $filteredEmployees = Employee::where('grade_id', $gradeId)
                ->orderBy('name')
                ->pluck('name', 'id')
                ->toArray();
            
            if (!empty($filteredEmployees)) {
                $employees = ['' => 'Seleccione un estudiante'] + $filteredEmployees;
            } else {
                $employees = ['' => 'No hay estudiantes en este grado'];
            }
        }

        return [
            Box::make([
                ID::make(),
                
                // ✅ CAMBIADO: Usar BelongsTo para la relación
                BelongsTo::make('Grado', 'grade', resource: GradeResource::class)
                    ->required()
                    ->searchable(),
                
                // ✅ CAMBIADO: Usar BelongsTo para la relación
                BelongsTo::make('Estudiante', 'employee', resource: EmployeeResource::class)
                    ->required()
                    ->searchable(),
                
                Date::make('Fecha', 'date')
                    ->required()
                    ->default($date),
                
                Checkbox::make('Asistió', 'attended')
                    ->default($attended),
                
                Text::make('Notas', 'notes')
                    ->default($notes)
                    ->nullable(),
            ]),
        ];
    }

    protected function buttons(): ListOf
    {
        return parent::buttons();
    }

    protected function formButtons(): ListOf
    {
        return parent::formButtons();
    }

    protected function rules(DataWrapperContract $item): array
    {
        return [];
    }

    protected function modifyFormComponent(FormBuilderContract $component): FormBuilderContract
    {
        return $component;
    }

    protected function topLayer(): array
    {
        return [
            ...parent::topLayer()
        ];
    }

    protected function mainLayer(): array
    {
        return [
            ...parent::mainLayer()
        ];
    }

    protected function bottomLayer(): array
    {
        return [
            ...parent::bottomLayer()
        ];
    }
}