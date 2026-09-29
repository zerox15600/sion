<?php

declare(strict_types=1);

namespace App\MoonShine\Resources\LunchAttendance\Pages;

use App\MoonShine\Resources\LunchAttendance\LunchAttendanceResource;
use App\MoonShine\Resources\Degree\DegreeResource;
use App\MoonShine\Resources\Group\GroupResource;
use App\MoonShine\Resources\Employee\EmployeeResource;
use MoonShine\Laravel\Pages\Crud\DetailPage;
use MoonShine\Laravel\Fields\Relationships\BelongsTo;
use MoonShine\UI\Fields\ID;
use MoonShine\UI\Fields\Date;
use MoonShine\UI\Fields\Checkbox;
use MoonShine\UI\Fields\Textarea;

class LunchAttendanceDetailPage extends DetailPage
{
    protected function fields(): iterable
    {
        return [
            ID::make(),
            BelongsTo::make('Grado', 'degree', resource: DegreeResource::class),
            BelongsTo::make('Grupo', 'group', resource: GroupResource::class),
            BelongsTo::make('Estudiante', 'employee', resource: EmployeeResource::class),
            Date::make('Fecha', 'date'),
            Checkbox::make('Asistió', 'attended'),
            Textarea::make('Notas', 'notes'),
        ];
    }
}