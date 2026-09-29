<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\LunchAttendance\Pages;

use App\MoonShine\Resources\LunchAttendance\LunchAttendanceResource;
use App\MoonShine\Resources\Degree\DegreeResource;
use App\MoonShine\Resources\Group\GroupResource;
use App\MoonShine\Resources\Employee\EmployeeResource;
use MoonShine\Laravel\Pages\Crud\FormPage;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\UI\Components\Layout\Box;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Date;
use MoonShine\UI\Fields\Checkbox;
use MoonShine\UI\Fields\Textarea;

class LunchAttendanceFormPage extends FormPage
{
    protected function fields(): iterable
    {
        return [
            Box::make('Registro de Asistencia', [
                ID::make(),
                
                BelongsTo::make('Grado', 'degree', resource: DegreeResource::class)
                    ->required()
                    ->searchable(),
                
                BelongsTo::make('Grupo', 'group', resource: GroupResource::class)
                    ->required()
                    ->searchable(),
                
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
            ]),
        ];
    }
}   