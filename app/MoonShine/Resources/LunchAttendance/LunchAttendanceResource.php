<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\LunchAttendance;

use App\Models\LunchAttendance;
use App\MoonShine\Resources\LunchAttendance\Pages\LunchAttendanceIndexPage;
use App\MoonShine\Resources\LunchAttendance\Pages\LunchAttendanceFormPage;
use App\MoonShine\Resources\LunchAttendance\Pages\LunchAttendanceDetailPage;
use App\MoonShine\Resources\Grade\GradeResource;
use App\MoonShine\Resources\Employee\EmployeeResource;
use MoonShine\Laravel\Resources\ModelResource;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\Contracts\Core\PageContract;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Date;
use MoonShine\UI\Fields\Checkbox;
use MoonShine\UI\Fields\Textarea;

class LunchAttendanceResource extends ModelResource
{
    protected string $model = LunchAttendance::class;
    protected string $title = 'Asistencia al Almuerzo';
    protected string $column = 'date';
    
    protected string $viewPermission = 'attendance.view';
    protected string $createPermission = 'attendance.create';
    protected string $updatePermission = 'attendance.edit';
    protected string $deletePermission = 'attendance.delete';

    protected function pages(): array
    {
        return [
            LunchAttendanceIndexPage::class,
            LunchAttendanceFormPage::class,
            LunchAttendanceDetailPage::class,
        ];
    }

    public function fields(): array
    {
        return [
            ID::make()->sortable(),
            
            // ✅ Usa el nombre de la relación: 'grade'
            BelongsTo::make('Grado', 'grade', resource: GradeResource::class)
                ->required()
                ->searchable(),
            
            // ✅ Usa el nombre de la relación: 'employee'
            BelongsTo::make('Estudiante', 'employee', resource: EmployeeResource::class)
                ->required()
                ->searchable(),
            
            Date::make('Fecha', 'date')
                ->required()
                ->default(now()),
            
            Checkbox::make('Asistió', 'attended')
                ->default(false),
            
            Textarea::make('Notas', 'notes')
                ->nullable(),
        ];
    }

    public function filters(): array
    {
        return [
            BelongsTo::make('Grado', 'grade', resource: GradeResource::class)
                ->nullable()
                ->searchable(),
            
            Date::make('Fecha', 'date')
                ->nullable(),
            
            Checkbox::make('Asistió', 'attended')
                ->nullable(),
        ];
    }
}