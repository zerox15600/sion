<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\LunchAttendance\Pages;

use App\MoonShine\Resources\LunchAttendance\LunchAttendanceResource;
use App\MoonShine\Resources\Degree\DegreeResource;
use App\MoonShine\Resources\Group\GroupResource;
use App\MoonShine\Resources\Employee\EmployeeResource;
use MoonShine\Laravel\Pages\Crud\IndexPage;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Date;
use MoonShine\UI\Fields\Checkbox;

class LunchAttendanceIndexPage extends IndexPage
{
    protected function fields(): iterable
    {
        return [
            ID::make()->sortable(),
            BelongsTo::make('Estudiante', 'employee', resource: EmployeeResource::class)
                ->sortable(),
            BelongsTo::make('Grado', 'degree', resource: DegreeResource::class)
                ->sortable(),
            BelongsTo::make('Grupo', 'group', resource: GroupResource::class)
                ->sortable(),
            Date::make('Fecha', 'date')
                ->sortable(),
            Checkbox::make('Asistió', 'attended')
                ->sortable(),
        ];
    }

    protected function filters(): iterable
    {
        return [
            BelongsTo::make('Grado', 'degree', resource: DegreeResource::class)
                ->nullable()
                ->searchable(),
            BelongsTo::make('Grupo', 'group', resource: GroupResource::class)
                ->nullable()
                ->searchable(),
            Date::make('Fecha', 'date')
                ->nullable(),
            Checkbox::make('Asistió', 'attended')
                ->nullable(),
        ];
    }
}